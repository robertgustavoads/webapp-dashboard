<?php
declare(strict_types=1);
// Busca os dados direto na API do Stract (https://hub.stract.to/api/v1) e grava nas tabelas do painel.
// A chave fica em config.php ('stract_api_key'); nunca vai para o GitHub.

const STRACT_API = 'https://hub.stract.to/api/v1';

class StractError extends RuntimeException { public int $wait = 0; }

function stract_key_set(): bool { return trim((string)(cfg()['stract_api_key'] ?? '')) !== ''; }

function stract_req(string $method, string $path, ?array $body = null, int $timeout = 150): array {
  $key = trim((string)(cfg()['stract_api_key'] ?? ''));
  if ($key === '') throw new StractError('Falta a chave do Stract no config.php (stract_api_key).');
  $ch = curl_init((cfg()['stract_api_url'] ?? STRACT_API) . $path);
  $headers = ['Authorization: Bearer ' . $key, 'Accept: application/json'];
  if ($body !== null) { $headers[] = 'Content-Type: application/json'; curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE)); }
  $retryAfter = 0;
  curl_setopt_array($ch, [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => $headers,
    CURLOPT_CONNECTTIMEOUT => 15, CURLOPT_TIMEOUT => $timeout,
    CURLOPT_HEADERFUNCTION => function ($ch, $h) use (&$retryAfter) { if (stripos($h, 'retry-after:') === 0) $retryAfter = (int)trim(substr($h, 12)); return strlen($h); }]);
  $raw = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $cerr = curl_error($ch); curl_close($ch);
  if ($raw === false) throw new StractError('Não consegui falar com o Stract: ' . $cerr);
  $j = json_decode((string)$raw, true);
  if ($code === 429) { $e = new StractError('Limite de chamadas do Stract; tentando de novo.'); $e->wait = max(5, $retryAfter ?: 20); throw $e; }
  if ($code >= 400 || !is_array($j)) {
    $m = $j['error']['message'] ?? ('HTTP ' . $code);
    if ($code === 401) $m = 'A chave do Stract não foi aceita (confira o stract_api_key no config.php).';
    throw new StractError($m);
  }
  return $j;
}

// Extração ao vivo, com todas as páginas. Linhas com chaves iguais ao slug do campo (ex.: insights.spend).
function stract_extract(array $payload): array {
  $owners = $payload['_owners'] ?? []; $acc = $payload['_acc'] ?? ''; unset($payload['_owners'], $payload['_acc']);
  if (!$owners) $owners = [''];
  $payload['limit'] = 1000;
  $last = null;
  foreach ($owners as $o) {
    $p = $payload;
    if ($o !== '') { $p['platform']['owner'] = $o; $p['accounts'][0]['owner'] = $o; }
    try { $r = stract_req('POST', '/extractions', $p); }
    catch (StractError $e) {
      if (!$e->wait && preg_match('/token|reautori|acesso|access|owner/i', $e->getMessage())) { $last = $e; continue; }
      throw $e;
    }
    if ($o !== '' && $acc !== '') q('REPLACE INTO settings (k, v) VALUES (?, ?)', ['owner_' . $acc, $o]);
    return stract_pages($r);
  }
  $tried = implode(', ', array_filter($owners)) ?: 'nenhum';
  throw new StractError(($last ? $last->getMessage() : 'Nenhum perfil do Stract tem acesso a esta conta.') . ' [perfis tentados: ' . $tried . ']');
}
function stract_pages(array $r): array {
  $d = $r['data'] ?? [];
  $rows = $d['rows'] ?? [];
  $id = $d['extraction_id'] ?? null; $off = count($rows);
  while ($id && count($rows) % 1000 === 0 && $off > 0) {
    $p = stract_req('GET', '/extractions/' . rawurlencode((string)$id) . '?limit=1000&offset=' . $off);
    $more = $p['data']['rows'] ?? [];
    if (!$more) break;
    $rows = array_merge($rows, $more); $off += count($more);
    if (count($more) < 1000) break;
  }
  return $rows;
}

// ---------- contas (cadastro) ----------
function stract_refresh_accounts(bool $force = false): void {
  if (!stract_key_set()) return;
  $last = (int)(q1("SELECT v FROM settings WHERE k = 'accounts_at'")['v'] ?? 0);
  if (!$force && time() - $last < 86400) return;
  q("REPLACE INTO settings (k, v) VALUES ('accounts_at', ?)", [(string)time()]);
  foreach (['facebook_ads' => 'stract_fb_accounts', 'instagram' => 'stract_ig_accounts'] as $slug => $table) {
    try {
      $acc = []; $all = []; $off = 0; $prev = null;
      do {
        $r = stract_req('GET', '/platforms/' . $slug . '?accounts_limit=100&accounts_offset=' . $off . '&fields_limit=1', null, 60);
        $page = $r['data']['accounts'] ?? $r['accounts'] ?? [];
        if ($page && ($page[0]['value'] ?? null) === $prev) break;
        $prev = $page[0]['value'] ?? null;
        $acc = array_merge($acc, $page); $off += count($page);
        foreach ($r['data']['owners'] ?? [] as $o) if (!empty($o['id'])) $all[(string)$o['id']] = 1;
      } while (count($page) >= 100 && $off < 5000);
      $all = array_keys($all);
      if (!$acc) continue;
      $ownerOf = function ($a) use ($all) {
        $o = $a['owner'] ?? $a['owner_id'] ?? null;
        if (is_array($o)) $o = $o['id'] ?? $o['value'] ?? null;
        return $o ? (string)$o : implode(',', $all);
      };
      db()->exec("DELETE FROM $table");
      $ins = db()->prepare($table === 'stract_fb_accounts' ? 'INSERT INTO stract_fb_accounts (account_id, name, owner) VALUES (?,?,?) ON DUPLICATE KEY UPDATE owner = CONCAT(owner, \',\', VALUES(owner))' : 'INSERT INTO stract_ig_accounts (ig_account_id, username, owner) VALUES (?,?,?) ON DUPLICATE KEY UPDATE owner = CONCAT(owner, \',\', VALUES(owner))');
      foreach ($acc as $a) $ins->execute([(string)$a['value'], mb_substr((string)($a['text'] ?? $a['value']), 0, 160), mb_substr($ownerOf($a), 0, 255)]);
    } catch (Throwable $e) { error_log('contas ' . $slug . ': ' . $e->getMessage()); }
  }
}
function account_owner(string $table, string $idcol, string $id): string {
  try { return (string)(q1("SELECT owner FROM $table WHERE $idcol = ?", [$id])['owner'] ?? ''); } catch (Throwable $e) { return ''; }
}

// ---------- campos ----------
const F_TYPES = [
  'adhoc._daily' => ['Date', 'date'], 'adhoc._year_month' => ['Year Month', 'date_year_month'], 'adhoc.extraction_date' => ['Extraction Date', 'date'],
  'insights.campaign_id' => ['Campaign ID', 'string'], 'insights.campaign_name' => ['Campaign Name', 'string'], 'insights.objective' => ['Objective', 'string'],
  'insights.ad_name' => ['Ad Name', 'string'], 'creative.instagram_permalink_url' => ['Instagram Permalink URL', 'string_url_image'],
  'insights.spend' => ['Spend (Cost, Amount Spent)', 'number_currency'], 'insights.impressions' => ['Impressions', 'number'], 'insights.reach' => ['Reach (Estimated)', 'number'],
  'insights.frequency' => ['Frequency', 'number'], 'actions.post_engagement' => ['Action Post Engagement', 'number'], 'actions.post_reaction' => ['Action Post Reactions', 'number'],
  'actions.comment' => ['Action Post Comments', 'number'], 'actions.onsite_conversion.post_save' => ['Action Post Save (Onsite Conversion)', 'number'],
  'actions.post' => ['Action Post Shares', 'number'], 'actions.video_view' => ['Action Video View', 'number'],
  'insights.video_thruplay_watched_actions' => ['Video Thruplay Watched Actions', 'number'], 'actions.link_click' => ['Action Link Clicks', 'number'],
  'insights.instagram_profile_visits' => ['Instagram Profile Visits', 'number'],
  'actions.onsite_conversion.messaging_conversation_started_7d' => ['Action Messaging Conversations Started (Onsite Conversion)', 'number'],
  'breakdowns.age' => ['Age (Breakdown)', 'string'], 'breakdowns.gender' => ['Gender (Breakdown)', 'string'],
  'breakdowns.publisher_platform' => ['Publisher Platform (Breakdown)', 'string'], 'breakdowns.platform_position' => ['Platform Position (Breakdown)', 'string'],
  'breakdowns.city' => ['City (Breakdown)', 'string'], 'breakdowns.country' => ['Country (Breakdown)', 'string'], 'breakdowns.follow_type' => ['Follow Type (Breakdown)', 'string'],
  'user_insights.reach' => ['User Insights Reach', 'number'], 'user_insights.views' => ['User Insights Views', 'number'],
  'user_insights.total_interactions' => ['User Insights Total Interactions', 'number'], 'user_insights.likes' => ['User Insights Likes', 'number'],
  'user_insights.comments' => ['User Insights Comments', 'number'], 'user_insights.shares' => ['User Insights Shares', 'number'], 'user_insights.saves' => ['User Insights Saves', 'number'],
  'user_insights.accounts_engaged' => ['User Insights Accounts Engaged', 'number'], 'user_insights.follows_and_unfollows' => ['User Insights Follows and Unfollows', 'number'],
  'demographics.follower_demographics' => ['Follower Demographics', 'number'], 'user.followers_count' => ['Total Followers (All Time)', 'number'],
  'media.id' => ['Media ID', 'string'], 'media.timestamp' => ['Media Timestamp', 'string'], 'media.media_product_type' => ['Media Product Type', 'string'],
  'media.media_type' => ['Media Type', 'string'], 'media.caption' => ['Media Caption', 'string'], 'media.permalink' => ['Media Permalink', 'string_url'],
  'media_insights.reach' => ['Media Insights Reach', 'number'], 'media_insights.views' => ['Media Insights Views', 'number'], 'media_insights.likes' => ['Media Insights Likes', 'number'],
  'media_insights.comments' => ['Media Insights Comments', 'number'], 'media_insights.saved' => ['Media Insights Saved', 'number'],
  'media_insights.shares' => ['Media Insights Shares', 'number'], 'media_insights.total_interactions' => ['Media Insights Total Interactions', 'number'],
];
const FB_DAILY = ['adhoc._daily', 'insights.campaign_id', 'insights.campaign_name', 'insights.objective', 'insights.ad_name', 'creative.instagram_permalink_url', 'insights.spend',
  'insights.impressions', 'insights.reach', 'actions.post_engagement', 'actions.post_reaction', 'actions.comment', 'actions.onsite_conversion.post_save', 'actions.post',
  'actions.video_view', 'insights.video_thruplay_watched_actions', 'actions.link_click', 'insights.instagram_profile_visits', 'actions.onsite_conversion.messaging_conversation_started_7d'];
const IG_SUM = ['user_insights.views', 'user_insights.total_interactions', 'user_insights.likes', 'user_insights.comments', 'user_insights.shares', 'user_insights.saves'];

function payload(array $c, string $plat, array $fields, string $since, string $until): array {
  $acc = $plat === 'facebook_ads' ? $c['fb_account_id'] : $c['ig_account_id'];
  $good = (string)(q1('SELECT v FROM settings WHERE k = ?', ['owner_' . $acc])['v'] ?? '');
  $list = $plat === 'facebook_ads' ? account_owner('stract_fb_accounts', 'account_id', $acc) : account_owner('stract_ig_accounts', 'ig_account_id', $acc);
  $owners = array_values(array_unique(array_filter(array_merge([$good], explode(',', $list)))));
  if (!$owners) {
    try {
      $r = stract_req('GET', '/platforms/' . $plat . '?q=' . rawurlencode(preg_replace('/^act_/', '', $acc)) . '&fields_limit=1', null, 60);
      foreach ($r['data']['accounts'] ?? [] as $a) if ((string)$a['value'] === $acc && !empty($a['owner'])) $owners[] = (string)$a['owner'];
      if (!$owners) foreach ($r['data']['owners'] ?? [] as $o) if (!empty($o['id'])) $owners[] = (string)$o['id'];
    } catch (Throwable $e) {}
  }
  return ['platform' => ['value' => $plat, 'text' => $plat === 'facebook_ads' ? 'Facebook Ads' : 'Instagram'],
    'accounts' => [['value' => $acc, 'text' => $acc]],
    'fields' => array_map(fn($f) => ['value' => $f, 'text' => F_TYPES[$f][0], 'type' => F_TYPES[$f][1]], $fields),
    'period' => 'custom', 'since' => $since, 'until' => $until, 'sort_column' => ['value' => $fields[0], 'text' => F_TYPES[$fields[0]][0]], 'is_descending' => false,
    '_owners' => $owners, '_acc' => $acc];
}

const COUNTRY_PT = ['BR' => 'Brasil', 'PT' => 'Portugal', 'ES' => 'Espanha', 'AO' => 'Angola', 'MZ' => 'Moçambique', 'FR' => 'França',
  'US' => 'EUA', 'AR' => 'Argentina', 'GB' => 'Reino Unido', 'IT' => 'Itália', 'DE' => 'Alemanha', 'CH' => 'Suíça', 'IE' => 'Irlanda',
  'BE' => 'Bélgica', 'NL' => 'Países Baixos', 'LU' => 'Luxemburgo', 'CV' => 'Cabo Verde', 'CA' => 'Canadá', 'JP' => 'Japão',
  'PY' => 'Paraguai', 'UY' => 'Uruguai', 'CL' => 'Chile', 'CO' => 'Colômbia', 'PE' => 'Peru', 'MX' => 'México', 'VE' => 'Venezuela', 'BO' => 'Bolívia'];

function ym($v): ?string {
  $v = trim((string)$v);
  if (preg_match('/^(\d{4})-?(\d{2})/', $v, $m)) return $m[1] . '-' . $m[2];
  $t = strtotime('1 ' . $v); return $t ? date('Y-m', $t) : null;
}

// ---------- plano de atualização ----------
// $full = true: todo o período do painel (cadastro). false: mês anterior e atual (botão Atualizar e rotina diária).
function plan_jobs(array $c, bool $full): array {
  [$months, $yday] = report_months($c);
  if (!$full) $months = array_slice($months, -2);
  $since = $months[0] . '-01';
  $J = [];
  $J[] = ['t' => 'fb_daily', 's' => $since, 'u' => $yday, 'label' => 'Meta Ads: dia a dia'];
  foreach (['account' => 'alcance do mês', 'campaign' => 'alcance por campanha', 'ad' => 'alcance por anúncio', 'age_gender' => 'idade e gênero', 'placement' => 'posicionamentos'] as $k => $l)
    $J[] = ['t' => 'fb_m_' . $k, 's' => $since, 'u' => $yday, 'label' => 'Meta Ads: ' . $l];
  if (!empty($c['ig_account_id'])) {
    $J[] = ['t' => 'ig_media', 's' => $since, 'u' => $yday, 'label' => 'Instagram: posts'];
    foreach ($months as $m) {
      $first = $m . '-01';
      $last = date('Y-m-t', strtotime($first));
      $u = min(date('Y-m-d', strtotime($first . ' +29 days')), $yday);
      $nm = month_pt($m);
      $J[] = ['t' => 'ig_m', 'm' => $m, 's' => $first, 'u' => $u, 'label' => "Instagram: $nm"];
      $J[] = ['t' => 'ig_m_eng', 'm' => $m, 's' => $first, 'u' => $u, 'label' => "Instagram: contas engajadas em $nm"];
      $J[] = ['t' => 'ig_m_fol', 'm' => $m, 's' => $first, 'u' => $u, 'label' => "Instagram: seguidores em $nm"];
      if (substr($last, 8) === '31' && $last <= $yday) {
        $J[] = ['t' => 'ig_m31', 'm' => $m, 's' => $last, 'u' => $last, 'label' => "Instagram: dia 31 de $nm"];
        $J[] = ['t' => 'ig_m31_fol', 'm' => $m, 's' => $last, 'u' => $last, 'label' => "Instagram: seguidores no dia 31 de $nm"];
      }
    }
    foreach (['age_gender' => 'idade e gênero', 'city' => 'cidades', 'country' => 'países', 'profile' => 'total de seguidores'] as $k => $l)
      $J[] = ['t' => 'ig_' . $k, 's' => $yday, 'u' => $yday, 'label' => 'Instagram: ' . $l];
  }
  return $J;
}
function month_pt(string $m): string {
  $n = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
  return $n[(int)substr($m, 5, 2) - 1] . '/' . substr($m, 0, 4);
}

function run_job(array $c, array $j): int {
  $acc = $c['fb_account_id']; $ig = $c['ig_account_id'] ?: null;
  $t = $j['t'];
  if ($t === 'fb_daily') {
    $rs = stract_extract(payload($c, 'facebook_ads', FB_DAILY, $j['s'], $j['u']));
    $pdo = db(); $pdo->beginTransaction();
    q('DELETE FROM fb_daily WHERE account_id = ? AND date >= ? AND date <= ?', [$acc, $j['s'], $j['u']]);
    $ins = $pdo->prepare('INSERT INTO fb_daily (account_id, date, campaign_id, campaign_name, objective, ad_name, permalink, spend, impressions, reach,
      post_engagement, reactions, comments, saves, shares, video_views, thruplay, link_clicks, profile_visits, conversations) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    foreach ($rs as $r) {
      $ins->execute([$acc, substr((string)$r['adhoc._daily'], 0, 10), $r['insights.campaign_id'] ?? null, mb_substr((string)($r['insights.campaign_name'] ?? ''), 0, 255),
        $r['insights.objective'] ?? null, mb_substr((string)($r['insights.ad_name'] ?? ''), 0, 255), mb_substr((string)($r['creative.instagram_permalink_url'] ?? ''), 0, 255),
        (float)($r['insights.spend'] ?? 0), (int)($r['insights.impressions'] ?? 0), (int)($r['insights.reach'] ?? 0), (int)($r['actions.post_engagement'] ?? 0),
        (int)($r['actions.post_reaction'] ?? 0), (int)($r['actions.comment'] ?? 0), (int)($r['actions.onsite_conversion.post_save'] ?? 0), (int)($r['actions.post'] ?? 0),
        (int)($r['actions.video_view'] ?? 0), (int)($r['insights.video_thruplay_watched_actions'] ?? 0), (int)($r['actions.link_click'] ?? 0),
        (int)($r['insights.instagram_profile_visits'] ?? 0), (int)($r['actions.onsite_conversion.messaging_conversation_started_7d'] ?? 0)]);
    }
    $pdo->commit(); return count($rs);
  }
  $FBM = [
    'fb_m_account' => ['fb_monthly_account', ['insights.reach', 'insights.frequency'], 'account_id, month, reach, frequency', fn($r) => [(int)($r['insights.reach'] ?? 0), (float)($r['insights.frequency'] ?? 0)]],
    'fb_m_campaign' => ['fb_monthly_campaign', ['insights.campaign_id', 'insights.reach'], 'account_id, month, campaign_id, reach', fn($r) => [(string)$r['insights.campaign_id'], (int)($r['insights.reach'] ?? 0)]],
    'fb_m_ad' => ['fb_monthly_ad', ['insights.campaign_id', 'insights.ad_name', 'insights.reach'], 'account_id, month, campaign_id, ad_name, reach',
      fn($r) => [(string)$r['insights.campaign_id'], mb_substr((string)$r['insights.ad_name'], 0, 255), (int)($r['insights.reach'] ?? 0)]],
    'fb_m_age_gender' => ['fb_monthly_age_gender', ['breakdowns.age', 'breakdowns.gender', 'insights.spend', 'insights.reach', 'insights.impressions', 'actions.post_engagement'],
      'account_id, month, age, gender, spend, reach, impressions, post_engagement',
      fn($r) => [(string)$r['breakdowns.age'], (string)$r['breakdowns.gender'], (float)($r['insights.spend'] ?? 0), (int)($r['insights.reach'] ?? 0), (int)($r['insights.impressions'] ?? 0), (int)($r['actions.post_engagement'] ?? 0)]],
    'fb_m_placement' => ['fb_monthly_placement', ['breakdowns.publisher_platform', 'breakdowns.platform_position', 'insights.spend', 'insights.reach', 'insights.impressions', 'actions.post_engagement'],
      'account_id, month, platform, position, spend, reach, impressions, post_engagement',
      fn($r) => [(string)$r['breakdowns.publisher_platform'], (string)$r['breakdowns.platform_position'], (float)($r['insights.spend'] ?? 0), (int)($r['insights.reach'] ?? 0), (int)($r['insights.impressions'] ?? 0), (int)($r['actions.post_engagement'] ?? 0)]],
  ];
  if (isset($FBM[$t])) {
    [$table, $fields, $cols, $map] = $FBM[$t];
    $rs = stract_extract(payload($c, 'facebook_ads', array_merge(['adhoc._year_month'], $fields), $j['s'], $j['u']));
    $byM = []; foreach ($rs as $r) { $m = ym($r['adhoc._year_month'] ?? ''); if ($m) $byM[$m][] = $r; }
    $pdo = db(); $pdo->beginTransaction();
    $n = count(explode(',', $cols));
    $ins = $pdo->prepare("INSERT IGNORE INTO $table ($cols) VALUES (" . implode(',', array_fill(0, $n, '?')) . ')');
    // apaga todos os meses consultados (inclusive os que voltaram vazios)
    for ($m = substr($j['s'], 0, 7); $m <= substr($j['u'], 0, 7); $m = date('Y-m', strtotime($m . '-01 +1 month'))) q("DELETE FROM $table WHERE account_id = ? AND month = ?", [$acc, $m]);
    foreach ($byM as $m => $rows) {
      $seen = [];
      foreach ($rows as $r) {
        $v = array_merge([$acc, $m], $map($r));
        if ($table === 'fb_monthly_campaign') { if (isset($seen[$v[2]])) continue; $seen[$v[2]] = 1; }
        $ins->execute($v);
      }
    }
    $pdo->commit(); return count($rs);
  }
  if (!$ig) return 0;
  if ($t === 'ig_media') {
    $rs = stract_extract(payload($c, 'instagram', ['media.timestamp', 'media.id', 'media.media_product_type', 'media.media_type', 'media.caption', 'media.permalink',
      'media_insights.reach', 'media_insights.views', 'media_insights.likes', 'media_insights.comments', 'media_insights.saved', 'media_insights.shares', 'media_insights.total_interactions'], $j['s'], $j['u']));
    $up = db()->prepare('REPLACE INTO ig_media (ig_account_id, media_id, published_at, product_type, media_type, caption, permalink, reach, views, likes, comments, saves, shares, interactions) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    foreach ($rs as $r) {
      if (empty($r['media.id']) || empty($r['media.timestamp'])) continue;
      $ts = (new DateTime((string)$r['media.timestamp']))->setTimezone(new DateTimeZone('UTC'));
      $up->execute([$ig, (string)$r['media.id'], $ts->format('Y-m-d H:i:s'), mb_substr((string)($r['media.media_product_type'] ?? ''), 0, 20), mb_substr((string)($r['media.media_type'] ?? ''), 0, 30), $r['media.caption'] ?? null,
        mb_substr((string)($r['media.permalink'] ?? ''), 0, 255), (int)($r['media_insights.reach'] ?? 0), (int)($r['media_insights.views'] ?? 0), (int)($r['media_insights.likes'] ?? 0),
        (int)($r['media_insights.comments'] ?? 0), (int)($r['media_insights.saved'] ?? 0), (int)($r['media_insights.shares'] ?? 0), (int)($r['media_insights.total_interactions'] ?? 0)]);
    }
    return count($rs);
  }
  $m = $j['m'] ?? null;
  $ensure = function () use ($ig, $m) { q('INSERT IGNORE INTO ig_monthly (ig_account_id, month) VALUES (?, ?)', [$ig, $m]); };
  if ($t === 'ig_m') {
    $r = stract_extract(payload($c, 'instagram', array_merge(['user_insights.reach'], IG_SUM), $j['s'], $j['u']))[0] ?? [];
    $ensure();
    q('UPDATE ig_monthly SET reach=?, views=?, interactions=?, likes=?, comments=?, shares=?, saves=? WHERE ig_account_id=? AND month=?',
      [(int)($r['user_insights.reach'] ?? 0), (int)($r['user_insights.views'] ?? 0), (int)($r['user_insights.total_interactions'] ?? 0), (int)($r['user_insights.likes'] ?? 0),
       (int)($r['user_insights.comments'] ?? 0), (int)($r['user_insights.shares'] ?? 0), (int)($r['user_insights.saves'] ?? 0), $ig, $m]);
    return 1;
  }
  if ($t === 'ig_m31') {
    $r = stract_extract(payload($c, 'instagram', IG_SUM, $j['s'], $j['u']))[0] ?? [];
    $ensure();
    q('UPDATE ig_monthly SET views=views+?, interactions=interactions+?, likes=likes+?, comments=comments+?, shares=shares+?, saves=saves+? WHERE ig_account_id=? AND month=?',
      [(int)($r['user_insights.views'] ?? 0), (int)($r['user_insights.total_interactions'] ?? 0), (int)($r['user_insights.likes'] ?? 0),
       (int)($r['user_insights.comments'] ?? 0), (int)($r['user_insights.shares'] ?? 0), (int)($r['user_insights.saves'] ?? 0), $ig, $m]);
    return 1;
  }
  if ($t === 'ig_m_eng') {
    $r = stract_extract(payload($c, 'instagram', ['user_insights.accounts_engaged'], $j['s'], $j['u']))[0] ?? [];
    $ensure(); q('UPDATE ig_monthly SET engaged=? WHERE ig_account_id=? AND month=?', [(int)($r['user_insights.accounts_engaged'] ?? 0), $ig, $m]);
    return 1;
  }
  if ($t === 'ig_m_fol' || $t === 'ig_m31_fol') {
    $rs = stract_extract(payload($c, 'instagram', ['breakdowns.follow_type', 'user_insights.follows_and_unfollows'], $j['s'], $j['u']));
    $f = 0; $u = 0;
    foreach ($rs as $r) { $v = (int)($r['user_insights.follows_and_unfollows'] ?? 0); if (($r['breakdowns.follow_type'] ?? '') === 'FOLLOWER') $f += $v; else $u += $v; }
    $ensure();
    if ($t === 'ig_m_fol') q('UPDATE ig_monthly SET follows=?, unfollows=? WHERE ig_account_id=? AND month=?', [$f, $u, $ig, $m]);
    else q('UPDATE ig_monthly SET follows=follows+?, unfollows=unfollows+? WHERE ig_account_id=? AND month=?', [$f, $u, $ig, $m]);
    return count($rs);
  }
  if ($t === 'ig_age_gender' || $t === 'ig_city' || $t === 'ig_country') {
    $dim = ['ig_age_gender' => ['breakdowns.age', 'breakdowns.gender'], 'ig_city' => ['breakdowns.city'], 'ig_country' => ['breakdowns.country']][$t];
    $rs = stract_extract(payload($c, 'instagram', array_merge($dim, ['demographics.follower_demographics']), $j['s'], $j['u']));
    if (!$rs) return 0;
    $pdo = db(); $pdo->beginTransaction();
    if ($t === 'ig_age_gender') {
      q('DELETE FROM ig_followers_age_gender WHERE ig_account_id = ?', [$ig]);
      foreach ($rs as $r) q('INSERT INTO ig_followers_age_gender (ig_account_id, age, gender, followers) VALUES (?,?,?,?)', [$ig, (string)$r['breakdowns.age'], (string)$r['breakdowns.gender'], (int)$r['demographics.follower_demographics']]);
    } elseif ($t === 'ig_city') {
      q('DELETE FROM ig_followers_city WHERE ig_account_id = ?', [$ig]);
      foreach ($rs as $r) q('INSERT INTO ig_followers_city (ig_account_id, city, followers) VALUES (?,?,?)', [$ig, mb_substr((string)$r['breakdowns.city'], 0, 120), (int)$r['demographics.follower_demographics']]);
    } else {
      q('DELETE FROM ig_followers_country WHERE ig_account_id = ?', [$ig]);
      foreach ($rs as $r) { $cc = (string)$r['breakdowns.country']; q('INSERT INTO ig_followers_country (ig_account_id, country, followers) VALUES (?,?,?)', [$ig, COUNTRY_PT[$cc] ?? $cc, (int)$r['demographics.follower_demographics']]); }
    }
    $pdo->commit(); return count($rs);
  }
  if ($t === 'ig_profile') {
    $r = stract_extract(payload($c, 'instagram', ['user.followers_count'], $j['s'], $j['u']))[0] ?? null;
    if ($r) q('REPLACE INTO ig_profile (ig_account_id, followers_count) VALUES (?, ?)', [$ig, (int)$r['user.followers_count']]);
    return 1;
  }
  return 0;
}

// ---------- fila (o admin roda um passo por chamada; a rotina diária roda tudo) ----------
function queue_start(array $c, bool $full): void {
  q('REPLACE INTO settings (k, v) VALUES (?, ?)', ['queue_' . $c['id'], json_encode(['jobs' => plan_jobs($c, $full), 'i' => 0, 'full' => $full, 'errors' => []])]);
}
function queue_get(int $id): ?array { $v = q1('SELECT v FROM settings WHERE k = ?', ['queue_' . $id])['v'] ?? null; return $v ? json_decode($v, true) : null; }
function queue_save(int $id, array $qq): void { q('REPLACE INTO settings (k, v) VALUES (?, ?)', ['queue_' . $id, json_encode($qq)]); }

// Roda o próximo passo. Devolve o estado para a barra de progresso.
function queue_step(array $c): array {
  $id = (int)$c['id']; $qq = queue_get($id);
  if (!$qq) return ['done' => true, 'i' => 0, 'total' => 0];
  $total = count($qq['jobs']);
  if ($qq['i'] >= $total) return ['done' => true, 'i' => $total, 'total' => $total, 'errors' => $qq['errors']];
  $job = $qq['jobs'][$qq['i']];
  @set_time_limit(180);
  try {
    run_job($c, $job);
  } catch (StractError $e) {
    if ($e->wait) return ['done' => false, 'i' => $qq['i'], 'total' => $total, 'label' => $job['label'], 'wait' => $e->wait];
    $qq['errors'][] = $job['label'] . ': ' . $e->getMessage();
  } catch (Throwable $e) {
    if (db()->inTransaction()) db()->rollBack();
    $qq['errors'][] = $job['label'] . ': ' . $e->getMessage();
  }
  $qq['i']++;
  queue_save($id, $qq);
  $done = $qq['i'] >= $total;
  if ($done) q('REPLACE INTO settings (k, v) VALUES (?, ?)', ['sync_' . $id, (string)time()]);
  return ['done' => $done, 'i' => $qq['i'], 'total' => $total, 'label' => $qq['jobs'][$qq['i']]['label'] ?? 'Concluído', 'errors' => $qq['errors']];
}

function queue_run_all(array $c, bool $full): array {
  queue_start($c, $full);
  while (true) {
    $s = queue_step($c);
    if (!empty($s['wait'])) { sleep((int)$s['wait']); continue; }
    if ($s['done']) return $s['errors'] ?? [];
  }
}

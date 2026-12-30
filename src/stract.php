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
  'adhoc.thumbnail_or_image' => ['Media Thumbnail or Image', 'string_url_image'], 'media_insights.reposts' => ['Media Insights Reposts', 'number'],
  'media_insights.follows' => ['Media Insights Follows', 'number'], 'media_insights.profile_visits' => ['Media Insights Profile Visits', 'number'],
  'media_insights.reels_skip_rate' => ['Media Insights Reels Skip Rate', 'number'], 'media_insights.ig_reels_avg_watch_time' => ['Media Insights IG Reels Avg Watch Time (Media Insights)', 'string'],
  'media_insights.ig_reels_video_view_total_time' => ['Media Insights IG Reels Video View Total Time (Media Insights)', 'number'],
  'media_insights.crossposted_views' => ['Media Insights Crossposted Views', 'number'], 'media_insights.replies' => ['Media Insights Replies', 'number'],
  'media_insights.link_clicks' => ['Media Insights Link Clicks', 'number'], 'media_insights.navigation' => ['Media Insights Navigation', 'number'],
  'breakdowns.story_navigation_action_type' => ['Story Navigation Action Type (Breakdown)', 'string'],
  'breakdowns.contact_button_type' => ['Contact Button Type (Breakdown)', 'string'], 'user_insights.profile_links_taps' => ['User Insights Profile Links Taps', 'number'],
  'user_insights.profile_views' => ['User Insights Profile Views', 'number'], 'user_insights.online_followers' => ['User Insights Online Followers', 'number'],
  'adhoc.daily' => ['Date', 'date'], 'adhoc.hour' => ['Hour', 'string'],
  'demographics.reached_audience_demographics' => ['Reached Audience Demographics', 'number'], 'demographics.engaged_audience_demographics' => ['Engaged Audience Demographics', 'number'],
  'user.follows_count' => ['Following', 'number'], 'user.media_count' => ['User Media Count', 'number'], 'user.name' => ['User Name', 'string'],
  'user.username' => ['User Account Name', 'string'], 'user.profile_picture_url' => ['User Profile Picture URL', 'string_url_image'], 'user.biography' => ['User Biography', 'string'],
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
  $social = ($c['panel'] ?? '') === 'social';
  if (!empty($c['fb_account_id'])) {
    $J[] = ['t' => 'fb_daily', 's' => $since, 'u' => $yday, 'label' => 'Meta Ads: dia a dia'];
    foreach (['account' => 'alcance do mês', 'campaign' => 'alcance por campanha', 'ad' => 'alcance por anúncio', 'age_gender' => 'idade e gênero', 'placement' => 'posicionamentos'] as $k => $l)
      $J[] = ['t' => 'fb_m_' . $k, 's' => $since, 'u' => $yday, 'label' => 'Meta Ads: ' . $l];
  }
  if (!empty($c['ig_account_id'])) {
    // posts: no cadastro, todo o período; na atualização, os últimos 90 dias (as métricas dos posts continuam crescendo)
    $ms = $full ? $since : max($since, date('Y-m-d', strtotime($yday . ' -89 days')));
    if ($social && !$full) { [$allm] = report_months($c); $ms = max($allm[0] . '-01', date('Y-m-d', strtotime($yday . ' -89 days'))); }
    $J[] = ['t' => 'ig_media', 's' => $ms, 'u' => date('Y-m-d'), 'label' => 'Instagram: posts'];   // posts até hoje (as métricas do dia ainda crescem)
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
        if ($social) $J[] = ['t' => 'ig_m31_pv', 'm' => $m, 's' => $last, 'u' => $last, 'label' => "Instagram: visitas ao perfil no dia 31 de $nm"];
      }
      if ($social) $J[] = ['t' => 'ig_m_pv', 'm' => $m, 's' => $first, 'u' => $u, 'label' => "Instagram: visitas ao perfil em $nm", 'first' => true];
      if ($social) $J[] = ['t' => 'ig_taps', 'm' => $m, 's' => $first, 'u' => min($last, $yday), 'label' => "Instagram: botões do perfil em $nm", 'soft' => true];
    }
    if ($social) {
      $p30 = [date('Y-m-d', strtotime($yday . ' -29 days')), $yday]; $p60 = [date('Y-m-d', strtotime($yday . ' -59 days')), date('Y-m-d', strtotime($yday . ' -30 days'))];
      foreach (['last30' => [$p30, 'últimos 30 dias'], 'prev30' => [$p60, '30 dias anteriores']] as $kind => [$r, $l]) {
        $J[] = ['t' => 'ig_p', 'k' => $kind, 's' => $r[0], 'u' => $r[1], 'label' => "Instagram: $l"];
        $J[] = ['t' => 'ig_p_eng', 'k' => $kind, 's' => $r[0], 'u' => $r[1], 'label' => "Instagram: contas engajadas, $l"];
        $J[] = ['t' => 'ig_p_fol', 'k' => $kind, 's' => $r[0], 'u' => $r[1], 'label' => "Instagram: seguidores, $l"];
        $J[] = ['t' => 'ig_p_pv', 'k' => $kind, 's' => $r[0], 'u' => $r[1], 'label' => "Instagram: visitas ao perfil, $l"];
        $J[] = ['t' => 'ig_taps', 'k' => $kind, 's' => $r[0], 'u' => $r[1], 'label' => "Instagram: botões do perfil, $l", 'soft' => true];
      }
      $J[] = ['t' => 'ig_online', 's' => date('Y-m-d', strtotime($yday . ' -6 days')), 'u' => $yday, 'label' => 'Instagram: horários dos seguidores', 'soft' => true];
      foreach (['reached' => 'alcançado', 'engaged' => 'que engajou'] as $kind => $l) foreach (['age_gender' => 'idade e gênero', 'city' => 'cidades', 'country' => 'países'] as $dim => $dl)
        $J[] = ['t' => 'ig_aud', 'k' => $kind, 'd' => $dim, 's' => $p30[0], 'u' => $p30[1], 'label' => "Instagram: público $l ($dl)", 'soft' => true];
      $J[] = ['t' => 'ig_stories', 's' => date('Y-m-d', strtotime($yday . ' -1 days')), 'u' => date('Y-m-d'), 'label' => 'Instagram: stories', 'soft' => true];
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
  if ($t === 'ig_media' || $t === 'ig_stories') {
    $fields = ['media.timestamp', 'media.id', 'media.media_product_type', 'media.media_type', 'media.caption', 'media.permalink', 'adhoc.thumbnail_or_image',
      'media_insights.reach', 'media_insights.views', 'media_insights.likes', 'media_insights.comments', 'media_insights.saved', 'media_insights.shares', 'media_insights.total_interactions',
      'media_insights.reposts', 'media_insights.follows', 'media_insights.profile_visits', 'media_insights.reels_skip_rate', 'media_insights.ig_reels_avg_watch_time',
      'media_insights.ig_reels_video_view_total_time', 'media_insights.crossposted_views', 'media_insights.replies', 'media_insights.link_clicks'];
    $rs = stract_extract(payload($c, 'instagram', $fields, $j['s'], $j['u']));
    $up = db()->prepare('INSERT INTO ig_media (ig_account_id, media_id, published_at, product_type, media_type, caption, permalink, reach, views, likes, comments, saves, shares, interactions,
      thumb, reposts, follows, profile_visits, skip_rate, avg_watch, watch_total, crossposted, replies, link_clicks) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
      ON DUPLICATE KEY UPDATE published_at=VALUES(published_at), product_type=VALUES(product_type), media_type=VALUES(media_type), caption=VALUES(caption), permalink=VALUES(permalink),
      reach=VALUES(reach), views=VALUES(views), likes=VALUES(likes), comments=VALUES(comments), saves=VALUES(saves), shares=VALUES(shares), interactions=VALUES(interactions),
      thumb=COALESCE(VALUES(thumb), thumb), reposts=VALUES(reposts), follows=VALUES(follows), profile_visits=VALUES(profile_visits), skip_rate=VALUES(skip_rate), avg_watch=VALUES(avg_watch),
      watch_total=VALUES(watch_total), crossposted=VALUES(crossposted), replies=VALUES(replies), link_clicks=VALUES(link_clicks)');
    $stories = [];
    foreach ($rs as $r) {
      if (empty($r['media.id']) || empty($r['media.timestamp'])) continue;
      $pt = mb_substr((string)($r['media.media_product_type'] ?? ''), 0, 20);
      if ($t === 'ig_stories' && $pt !== 'STORY') continue;
      if ($pt === 'STORY') $stories[] = (string)$r['media.id'];
      $ts = (new DateTime((string)$r['media.timestamp']))->setTimezone(new DateTimeZone('UTC'));
      $aw = (string)($r['media_insights.ig_reels_avg_watch_time'] ?? '');
      $awS = preg_match('/^(\d+):(\d+):(\d+)/', $aw, $mm) ? $mm[1] * 3600 + $mm[2] * 60 + $mm[3] : (is_numeric($aw) ? (int)round($aw > 1000 ? $aw / 1000 : $aw) : null);
      $sk = $r['media_insights.reels_skip_rate'] ?? null;
      $thumb = (string)($r['adhoc.thumbnail_or_image'] ?? '');
      $up->execute([$ig, (string)$r['media.id'], $ts->format('Y-m-d H:i:s'), $pt, mb_substr((string)($r['media.media_type'] ?? ''), 0, 30), $r['media.caption'] ?? null,
        mb_substr((string)($r['media.permalink'] ?? ''), 0, 255), (int)($r['media_insights.reach'] ?? 0), (int)($r['media_insights.views'] ?? 0), (int)($r['media_insights.likes'] ?? 0),
        (int)($r['media_insights.comments'] ?? 0), (int)($r['media_insights.saved'] ?? 0), (int)($r['media_insights.shares'] ?? 0), (int)($r['media_insights.total_interactions'] ?? 0),
        $thumb !== '' ? mb_substr($thumb, 0, 1000) : null, (int)($r['media_insights.reposts'] ?? 0), (int)($r['media_insights.follows'] ?? 0), (int)($r['media_insights.profile_visits'] ?? 0),
        ($sk === null || $sk === '' || $pt !== 'REELS') ? null : (float)$sk, $awS, isset($r['media_insights.ig_reels_video_view_total_time']) ? (int)$r['media_insights.ig_reels_video_view_total_time'] : null,
        (int)($r['media_insights.crossposted_views'] ?? 0), (int)($r['media_insights.replies'] ?? 0), (int)($r['media_insights.link_clicks'] ?? 0)]);
      if ($thumb !== '') save_thumb((string)$r['media.id'], $thumb);
    }
    if ($t === 'ig_stories' && $stories) {
      try {
        $nv = stract_extract(payload($c, 'instagram', ['media.id', 'breakdowns.story_navigation_action_type', 'media_insights.navigation'], $j['s'], $j['u']));
        $by = []; foreach ($nv as $r) { $id = (string)($r['media.id'] ?? ''); if (in_array($id, $stories, true)) $by[$id][(string)$r['breakdowns.story_navigation_action_type']] = (int)$r['media_insights.navigation']; }
        foreach ($by as $id => $v) q('UPDATE ig_media SET nav = ? WHERE ig_account_id = ? AND media_id = ?', [json_encode($v), $ig, $id]);
      } catch (Throwable $e) {}
    }
    return count($rs);
  }
  if ($t === 'ig_p' || $t === 'ig_p_eng' || $t === 'ig_p_fol' || $t === 'ig_p_pv') {
    $k = $j['k'];
    q('INSERT INTO ig_period (ig_account_id, kind, since, until) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE since=VALUES(since), until=VALUES(until)', [$ig, $k, $j['s'], $j['u']]);
    if ($t === 'ig_p') {
      $r = stract_extract(payload($c, 'instagram', array_merge(['user_insights.reach'], IG_SUM), $j['s'], $j['u']))[0] ?? [];
      q('UPDATE ig_period SET reach=?, views=?, interactions=?, likes=?, comments=?, shares=?, saves=? WHERE ig_account_id=? AND kind=?',
        [(int)($r['user_insights.reach'] ?? 0), (int)($r['user_insights.views'] ?? 0), (int)($r['user_insights.total_interactions'] ?? 0), (int)($r['user_insights.likes'] ?? 0),
         (int)($r['user_insights.comments'] ?? 0), (int)($r['user_insights.shares'] ?? 0), (int)($r['user_insights.saves'] ?? 0), $ig, $k]);
    } elseif ($t === 'ig_p_eng') {
      $r = stract_extract(payload($c, 'instagram', ['user_insights.accounts_engaged'], $j['s'], $j['u']))[0] ?? [];
      q('UPDATE ig_period SET engaged=? WHERE ig_account_id=? AND kind=?', [(int)($r['user_insights.accounts_engaged'] ?? 0), $ig, $k]);
    } elseif ($t === 'ig_p_pv') {
      $r = stract_extract(payload($c, 'instagram', ['user_insights.profile_views'], $j['s'], $j['u']))[0] ?? [];
      q('UPDATE ig_period SET profile_views=? WHERE ig_account_id=? AND kind=?', [(int)($r['user_insights.profile_views'] ?? 0), $ig, $k]);
    } else {
      $rs = stract_extract(payload($c, 'instagram', ['breakdowns.follow_type', 'user_insights.follows_and_unfollows'], $j['s'], $j['u']));
      $f = 0; $u = 0; foreach ($rs as $r) { $v = (int)($r['user_insights.follows_and_unfollows'] ?? 0); if (($r['breakdowns.follow_type'] ?? '') === 'FOLLOWER') $f += $v; else $u += $v; }
      q('UPDATE ig_period SET follows=?, unfollows=? WHERE ig_account_id=? AND kind=?', [$f, $u, $ig, $k]);
    }
    return 1;
  }
  if ($t === 'ig_online') {
    $rs = stract_extract(payload($c, 'instagram', ['adhoc.daily', 'adhoc.hour', 'user_insights.online_followers'], $j['s'], $j['u']));
    $pt = new DateTimeZone('America/Los_Angeles'); $br = new DateTimeZone('America/Sao_Paulo');   // o Instagram informa a hora no fuso do Pacífico
    foreach ($rs as $r) {
      if (empty($r['adhoc.daily'])) continue;
      $d = (new DateTime(substr((string)$r['adhoc.daily'], 0, 10) . ' ' . substr((string)($r['adhoc.hour'] ?? '00:00'), 0, 5), $pt))->setTimezone($br);
      q('REPLACE INTO ig_online (ig_account_id, date, hour, followers) VALUES (?,?,?,?)', [$ig, $d->format('Y-m-d'), (int)$d->format('G'), (int)($r['user_insights.online_followers'] ?? 0)]);
    }
    return count($rs);
  }
  if ($t === 'ig_aud') {
    $metric = $j['k'] === 'engaged' ? 'demographics.engaged_audience_demographics' : 'demographics.reached_audience_demographics';
    $dims = ['age_gender' => ['breakdowns.age', 'breakdowns.gender'], 'city' => ['breakdowns.city'], 'country' => ['breakdowns.country']][$j['d']];
    $rs = stract_extract(payload($c, 'instagram', array_merge($dims, [$metric]), $j['s'], $j['u']));
    q('DELETE FROM ig_audience WHERE ig_account_id = ? AND kind = ? AND dim = ?', [$ig, $j['k'], $j['d']]);
    foreach ($rs as $r) {
      $k1 = (string)($r[$dims[0]] ?? ''); if ($j['d'] === 'country') $k1 = COUNTRY_PT[$k1] ?? $k1;
      q('INSERT INTO ig_audience (ig_account_id, kind, dim, k1, k2, value) VALUES (?,?,?,?,?,?)', [$ig, $j['k'], $j['d'], mb_substr($k1, 0, 120), (string)($r[$dims[1] ?? ''] ?? ''), (int)($r[$metric] ?? 0)]);
    }
    return count($rs);
  }
  if ($t === 'ig_taps') {
    // toques nos botões de contato do perfil (e-mail, ligar, rota, mensagem...). O link da bio não é informado pela API.
    $rs = stract_extract(payload($c, 'instagram', ['breakdowns.contact_button_type', 'user_insights.profile_links_taps'], $j['s'], $j['u']));
    $by = []; foreach ($rs as $r) { $k = (string)($r['breakdowns.contact_button_type'] ?? ''); if ($k === '') continue; $by[$k] = ($by[$k] ?? 0) + (int)($r['user_insights.profile_links_taps'] ?? 0); }
    $tot = array_sum($by);
    if (isset($j['k'])) {
      q('INSERT INTO ig_period (ig_account_id, kind, since, until) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE since=VALUES(since), until=VALUES(until)', [$ig, $j['k'], $j['s'], $j['u']]);
      q('UPDATE ig_period SET taps=?, taps_json=? WHERE ig_account_id=? AND kind=?', [$tot, json_encode($by), $ig, $j['k']]);
    } else {
      q('INSERT IGNORE INTO ig_monthly (ig_account_id, month) VALUES (?, ?)', [$ig, $j['m']]);
      q('UPDATE ig_monthly SET taps=?, taps_json=? WHERE ig_account_id=? AND month=?', [$tot, json_encode($by), $ig, $j['m']]);
    }
    return count($rs);
  }
  if ($t === 'ig_m_pv' || $t === 'ig_m31_pv') {
    $m = $j['m'];
    $r = stract_extract(payload($c, 'instagram', ['user_insights.profile_views'], $j['s'], $j['u']))[0] ?? [];
    q('INSERT IGNORE INTO ig_monthly (ig_account_id, month) VALUES (?, ?)', [$ig, $m]);
    if ($t === 'ig_m_pv') q('UPDATE ig_monthly SET profile_views=? WHERE ig_account_id=? AND month=?', [(int)($r['user_insights.profile_views'] ?? 0), $ig, $m]);
    else q('UPDATE ig_monthly SET profile_views=profile_views+? WHERE ig_account_id=? AND month=?', [(int)($r['user_insights.profile_views'] ?? 0), $ig, $m]);
    return 1;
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
    $r = stract_extract(payload($c, 'instagram', ['user.username', 'user.followers_count', 'user.follows_count', 'user.media_count', 'user.name', 'user.profile_picture_url', 'user.biography'], $j['s'], $j['u']))[0] ?? null;
    if ($r) {
      $pic = (string)($r['user.profile_picture_url'] ?? '');
      q('REPLACE INTO ig_profile (ig_account_id, followers_count, following, media_count, name, picture, bio) VALUES (?,?,?,?,?,?,?)',
        [$ig, (int)$r['user.followers_count'], (int)($r['user.follows_count'] ?? 0), (int)($r['user.media_count'] ?? 0), mb_substr((string)($r['user.name'] ?? ''), 0, 160), $pic ? mb_substr($pic, 0, 1000) : null, $r['user.biography'] ?? null]);
      if ($pic) save_thumb('perfil_' . $ig, $pic, true);
    }
    return 1;
  }
  return 0;
}

// ---------- miniaturas ----------
// Os links de imagem do Instagram expiram; guardamos uma cópia em thumbs/<id>.jpg.
function thumb_dir(): string { $d = __DIR__ . '/../thumbs'; if (!is_dir($d)) @mkdir($d, 0755, true); return $d; }
function save_thumb(string $id, string $url, bool $refresh = false): void {
  if (!preg_match('/^[A-Za-z0-9_]+$/', $id) || !preg_match('#^https://#', $url)) return;
  $f = thumb_dir() . '/' . $id . '.jpg';
  if (!$refresh && is_file($f) && filesize($f) > 500) return;
  $ch = curl_init($url);
  curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 20, CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_USERAGENT => 'Mozilla/5.0 BusDigitalPainel']);
  $img = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $type = (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE); curl_close($ch);
  if ($img === false || $code !== 200 || strlen((string)$img) < 500 || stripos($type, 'image') === false) return;
  // reduz para no máximo 480px de largura quando o GD estiver disponível
  if (function_exists('imagecreatefromstring') && ($src = @imagecreatefromstring($img))) {
    $w = imagesx($src); $h = imagesy($src);
    if ($w > 480) { $nh = (int)round($h * 480 / $w); $dst = imagecreatetruecolor(480, $nh); imagecopyresampled($dst, $src, 0, 0, 0, 0, 480, $nh, $w, $h); ob_start(); imagejpeg($dst, null, 82); $img = ob_get_clean(); imagedestroy($dst); }
    imagedestroy($src);
  }
  @file_put_contents($f, $img);
}
function thumb_url(string $id, ?string $remote): ?string {
  $f = __DIR__ . '/../thumbs/' . $id . '.jpg';
  if (preg_match('/^[A-Za-z0-9_]+$/', $id) && is_file($f)) return base_url('thumbs/' . $id . '.jpg') . '?v=' . filemtime($f);
  return $remote ?: null;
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
    if (empty($job['soft'])) $qq['errors'][] = $job['label'] . ': ' . $e->getMessage();
  } catch (Throwable $e) {
    if (db()->inTransaction()) db()->rollBack();
    if (empty($job['soft'])) $qq['errors'][] = $job['label'] . ': ' . $e->getMessage();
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

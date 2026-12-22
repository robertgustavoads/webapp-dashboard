<?php
declare(strict_types=1);
// Copia os dados que o Stract grava nas tabelas st_<chave>_<tipo> para as tabelas do painel.
// O Stract nomeia as colunas pelo campo, trocando "." por "_" (ex.: insights.spend -> insights_spend).

function st_table(string $key, string $type): ?string {
  $t = 'st_' . $key . '_' . $type;
  static $have = null;
  if ($have === null) { $have = []; foreach (db()->query('SHOW TABLES')->fetchAll(PDO::FETCH_NUM) as $r) $have[$r[0]] = 1; }
  return isset($have[$t]) ? $t : null;
}

function st_rows(string $key, string $type): ?array {
  $t = st_table($key, $type);
  return $t ? q("SELECT * FROM `$t`") : null;
}

// "2026-12", "202612", "2026-12-01", "Dec 2026"... -> "2026-12"
function st_month($v): ?string {
  $v = trim((string)$v);
  if (preg_match('/^(\d{4})-?(\d{2})/', $v, $m)) return $m[1] . '-' . $m[2];
  $t = strtotime('1 ' . $v);
  return $t ? date('Y-m', $t) : null;
}

function st_key(array $c): string {
  if (!empty($c['stract_key'])) return $c['stract_key'];
  $full = str_replace('-', '_', $c['slug']);
  if (st_table($full, 'fb_daily')) return $full;
  $first = explode('-', $c['slug'])[0];
  if (st_table($first, 'fb_daily')) return $first;
  return $full;
}

const COUNTRY_PT = ['BR' => 'Brasil', 'PT' => 'Portugal', 'ES' => 'Espanha', 'AO' => 'Angola', 'MZ' => 'Moçambique', 'FR' => 'França',
  'US' => 'EUA', 'AR' => 'Argentina', 'GB' => 'Reino Unido', 'IT' => 'Itália', 'DE' => 'Alemanha', 'CH' => 'Suíça', 'IE' => 'Irlanda',
  'BE' => 'Bélgica', 'NL' => 'Países Baixos', 'LU' => 'Luxemburgo', 'CV' => 'Cabo Verde', 'CA' => 'Canadá', 'JP' => 'Japão',
  'PY' => 'Paraguai', 'UY' => 'Uruguai', 'CL' => 'Chile', 'CO' => 'Colômbia', 'PE' => 'Peru', 'MX' => 'México', 'VE' => 'Venezuela', 'BO' => 'Bolívia'];

function sync_client(array $c, bool $force = false): ?string {
  $flag = 'sync_' . $c['id'];
  $last = (int)(q1('SELECT v FROM settings WHERE k = ?', [$flag])['v'] ?? 0);
  if (!$force && time() - $last < 900) return null;
  q('REPLACE INTO settings (k, v) VALUES (?, ?)', [$flag, (string)time()]);

  $k = st_key($c); $acc = $c['fb_account_id']; $ig = $c['ig_account_id'] ?: null;
  $pdo = db(); $pdo->beginTransaction();
  try {
    // Meta Ads diário
    if (($rs = st_rows($k, 'fb_daily')) !== null && $rs) {
      $dates = array_map(fn($r) => substr((string)$r['adhoc__daily'], 0, 10), $rs);
      q('DELETE FROM fb_daily WHERE account_id = ? AND date >= ? AND date <= ?', [$acc, min($dates), max($dates)]);
      $ins = $pdo->prepare('INSERT INTO fb_daily (account_id, date, campaign_id, campaign_name, objective, ad_name, permalink, spend, impressions, reach,
        post_engagement, reactions, comments, saves, shares, video_views, thruplay, link_clicks, profile_visits, conversations) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
      foreach ($rs as $r) {
        $ins->execute([$acc, substr((string)$r['adhoc__daily'], 0, 10), $r['insights_campaign_id'], mb_substr((string)$r['insights_campaign_name'], 0, 255),
          $r['insights_objective'], mb_substr((string)$r['insights_ad_name'], 0, 255), mb_substr((string)($r['creative_instagram_permalink_url'] ?? ''), 0, 255),
          (float)$r['insights_spend'], (int)$r['insights_impressions'], (int)$r['insights_reach'], (int)$r['actions_post_engagement'],
          (int)$r['actions_post_reaction'], (int)$r['actions_comment'], (int)$r['actions_onsite_conversion_post_save'], (int)$r['actions_post'],
          (int)$r['actions_video_view'], (int)$r['insights_video_thruplay_watched_actions'], (int)$r['actions_link_click'],
          (int)$r['insights_instagram_profile_visits'], (int)$r['actions_onsite_conversion_messaging_conversation_started_7d']]);
      }
    }
    // Meta Ads mensal: apaga os meses que vieram e grava de novo
    $monthly = [
      'fb_m_account' => ['fb_monthly_account', 'account_id, month, reach, frequency', fn($r) => [(int)$r['insights_reach'], (float)$r['insights_frequency']]],
      'fb_m_campaign' => ['fb_monthly_campaign', 'account_id, month, campaign_id, reach', fn($r) => [(string)$r['insights_campaign_id'], (int)$r['insights_reach']]],
      'fb_m_ad' => ['fb_monthly_ad', 'account_id, month, campaign_id, ad_name, reach', fn($r) => [(string)$r['insights_campaign_id'], mb_substr((string)$r['insights_ad_name'], 0, 255), (int)$r['insights_reach']]],
      'fb_m_age_gender' => ['fb_monthly_age_gender', 'account_id, month, age, gender, spend, reach, impressions, post_engagement',
        fn($r) => [(string)$r['breakdowns_age'], (string)$r['breakdowns_gender'], (float)$r['insights_spend'], (int)$r['insights_reach'], (int)$r['insights_impressions'], (int)$r['actions_post_engagement']]],
      'fb_m_placement' => ['fb_monthly_placement', 'account_id, month, platform, position, spend, reach, impressions, post_engagement',
        fn($r) => [(string)$r['breakdowns_publisher_platform'], (string)$r['breakdowns_platform_position'], (float)$r['insights_spend'], (int)$r['insights_reach'], (int)$r['insights_impressions'], (int)$r['actions_post_engagement']]],
    ];
    foreach ($monthly as $type => [$table, $cols, $map]) {
      $rs = st_rows($k, $type); if (!$rs) continue;
      $byM = []; foreach ($rs as $r) { $m = st_month($r['adhoc__year_month']); if ($m) $byM[$m][] = $r; }
      $n = count(explode(',', $cols));
      $ins = $pdo->prepare("INSERT INTO $table ($cols) VALUES (" . implode(',', array_fill(0, $n, '?')) . ')');
      foreach ($byM as $m => $rows) {
        q("DELETE FROM $table WHERE account_id = ? AND month = ?", [$acc, $m]);
        $seen = [];
        foreach ($rows as $r) {
          $vals = array_merge([$acc, $m], $map($r));
          if ($table === 'fb_monthly_campaign') { if (isset($seen[$vals[2]])) continue; $seen[$vals[2]] = 1; }
          $ins->execute($vals);
        }
      }
    }

    if ($ig) {
      // Instagram por mês: o Stract grava todo dia o acumulado do mês até ontem; vale a leitura mais recente de cada mês.
      $latest = function (?array $rs): array {
        $out = [];
        foreach ($rs ?? [] as $r) {
          $d = (string)$r['adhoc_extraction_date'];
          if ((int)substr($d, 8, 2) === 1) continue;           // no dia 1 o mês ainda não tem dados
          $m = substr($d, 0, 7);
          if (!isset($out[$m]) || $d >= $out[$m]['d']) $out[$m] = ['d' => $d, 'rows' => ($out[$m]['d'] ?? '') === $d ? array_merge($out[$m]['rows'], [$r]) : [$r]];
        }
        return $out;
      };
      $A = $latest(st_rows($k, 'ig_month')); $E = $latest(st_rows($k, 'ig_engaged')); $FO = $latest(st_rows($k, 'ig_follows'));
      $saves = [];
      if (($mr = st_rows($k, 'ig_media')) !== null) {
        $up = $pdo->prepare('REPLACE INTO ig_media (ig_account_id, media_id, published_at, product_type, media_type, caption, permalink, reach, views, likes, comments, saves, shares, interactions)
          VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        foreach ($mr as $r) {
          $ts = (new DateTime((string)$r['media_timestamp']))->setTimezone(new DateTimeZone('UTC'));
          $up->execute([$ig, (string)$r['media_id'], $ts->format('Y-m-d H:i:s'), $r['media_media_product_type'], $r['media_media_type'], $r['media_caption'],
            mb_substr((string)$r['media_permalink'], 0, 255), (int)$r['media_insights_reach'], (int)$r['media_insights_views'], (int)$r['media_insights_likes'],
            (int)$r['media_insights_comments'], (int)$r['media_insights_saved'], (int)$r['media_insights_shares'], (int)$r['media_insights_total_interactions']]);
          $lm = (clone $ts)->setTimezone(new DateTimeZone('America/Sao_Paulo'))->format('Y-m');
          $saves[$lm] = ($saves[$lm] ?? 0) + (int)$r['media_insights_saved'];
        }
      }
      foreach ($A as $m => $x) {
        $r = $x['rows'][0];
        $fol = 0; $unf = 0;
        foreach ($FO[$m]['rows'] ?? [] as $f) { if ($f['breakdowns_follow_type'] === 'FOLLOWER') $fol = (int)$f['user_insights_follows_and_unfollows']; else $unf = (int)$f['user_insights_follows_and_unfollows']; }
        q('REPLACE INTO ig_monthly (ig_account_id, month, reach, views, interactions, likes, comments, shares, saves, engaged, follows, unfollows) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)',
          [$ig, $m, (int)$r['user_insights_reach'], (int)$r['user_insights_views'], (int)$r['user_insights_total_interactions'], (int)$r['user_insights_likes'],
           (int)$r['user_insights_comments'], (int)$r['user_insights_shares'], $saves[$m] ?? 0, (int)($E[$m]['rows'][0]['user_insights_accounts_engaged'] ?? 0), $fol, $unf]);
      }
      // Demografia e seguidores: foto do dia
      if ($rs = st_rows($k, 'ig_age_gender')) {
        q('DELETE FROM ig_followers_age_gender WHERE ig_account_id = ?', [$ig]);
        foreach ($rs as $r) q('INSERT INTO ig_followers_age_gender (ig_account_id, age, gender, followers) VALUES (?,?,?,?)', [$ig, $r['breakdowns_age'], $r['breakdowns_gender'], (int)$r['demographics_follower_demographics']]);
      }
      if ($rs = st_rows($k, 'ig_city')) {
        q('DELETE FROM ig_followers_city WHERE ig_account_id = ?', [$ig]);
        foreach ($rs as $r) q('INSERT INTO ig_followers_city (ig_account_id, city, followers) VALUES (?,?,?)', [$ig, mb_substr((string)$r['breakdowns_city'], 0, 120), (int)$r['demographics_follower_demographics']]);
      }
      if ($rs = st_rows($k, 'ig_country')) {
        q('DELETE FROM ig_followers_country WHERE ig_account_id = ?', [$ig]);
        foreach ($rs as $r) { $cc = (string)$r['breakdowns_country']; q('INSERT INTO ig_followers_country (ig_account_id, country, followers) VALUES (?,?,?)', [$ig, COUNTRY_PT[$cc] ?? $cc, (int)$r['demographics_follower_demographics']]); }
      }
      if ($rs = st_rows($k, 'ig_profile')) {
        q('REPLACE INTO ig_profile (ig_account_id, followers_count) VALUES (?, ?)', [$ig, (int)$rs[0]['user_followers_count']]);
      }
    }
    $pdo->commit();
    return null;
  } catch (Throwable $e) {
    $pdo->rollBack();
    error_log('sync ' . $c['slug'] . ': ' . $e->getMessage());
    return $e->getMessage();
  }
}

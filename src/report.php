<?php
declare(strict_types=1);
// Monta os dados de um cliente no mesmo formato usado pela página do painel.

function report_months(array $c): array {
  $tz = new DateTimeZone('America/Sao_Paulo');
  $last = (new DateTime('yesterday', $tz));
  $end = $last->format('Y-m');
  $start = $c['start_month'] ?: (clone $last)->modify('first day of this month')->modify('-4 months')->format('Y-m');
  $out = []; $d = DateTime::createFromFormat('Y-m-d', $start . '-01', $tz);
  while ($d->format('Y-m') <= $end) { $out[] = $d->format('Y-m'); $d->modify('+1 month'); }
  return [$out, $last->format('Y-m-d')];
}

function post_title(?string $cap): string {
  $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string)$cap)), fn($l) => $l !== ''));
  $t = $lines[0] ?? 'Post sem legenda';
  $t = preg_replace('/^[^\p{L}\p{N}]+/u', '', $t) ?: $t;
  if (mb_strlen($t) < 14 && isset($lines[1])) $t .= ' ' . (preg_replace('/^[^\p{L}\p{N}]+/u', '', $lines[1]) ?: $lines[1]);
  return mb_strlen($t) > 70 ? mb_substr($t, 0, 70) . '…' : $t;
}

function camp_type(string $name, ?string $obj, int $conv): string {
  if ($obj === 'OUTCOME_SALES') return 'SITE';
  if (stripos($name, 'whatsapp') !== false) return 'WPP';
  if ($obj === 'LINK_CLICKS' || stripos($name, 'tráfego') !== false || stripos($name, 'trafego') !== false) return 'LINK';
  if ($conv > 0) return 'WPP';
  return 'ENG';
}

function build_report(array $c): array {
  [$months, $lastDay] = report_months($c);
  $acc = $c['fb_account_id']; $ig = $c['ig_account_id'] ?: null;
  $first = $months[0] . '-01';
  $num = ['spend','impressions','post_engagement','reactions','comments','saves','shares','video_views','thruplay','link_clicks','profile_visits','conversations'];

  $rows = q('SELECT * FROM fb_daily WHERE account_id = ? AND date >= ? AND date <= ? ORDER BY date', [$acc, $first, $lastDay]);
  $byMonth = [];
  foreach ($rows as $r) { $byMonth[substr((string)$r['date'], 0, 7)][] = $r; }
  $sumRows = function (array $rs) use ($num): array {
    $a = array_fill_keys($num, 0.0); $a['reach_sum'] = 0;
    foreach ($rs as $r) { foreach ($num as $k) $a[$k] += (float)$r[$k]; $a['reach_sum'] += (int)$r['reach']; }
    return $a;
  };

  $M = []; $S = [];
  foreach ($months as $m) {
    $rs = $byMonth[$m] ?? []; $a = $sumRows($rs);
    $mr = q1('SELECT reach, frequency FROM fb_monthly_account WHERE account_id = ? AND month = ?', [$acc, $m]);
    $A = null;
    if ($a['spend'] > 0) {
      $A = ['spend' => round($a['spend'], 2), 'reach' => (int)($mr['reach'] ?? 0), 'impr' => (int)$a['impressions'],
        'freq' => (float)($mr['frequency'] ?? 0), 'cpm' => $a['impressions'] ? $a['spend'] / $a['impressions'] * 1000 : 0,
        'eng' => (int)$a['post_engagement'], 'react' => (int)$a['reactions'], 'comm' => (int)$a['comments'], 'save' => (int)$a['saves'],
        'share' => (int)$a['shares'], 'vv' => (int)$a['video_views'], 'thru' => (int)$a['thruplay'], 'clicks' => (int)$a['link_clicks'],
        'prof' => (int)$a['profile_visits'], 'conv' => (int)$a['conversations']];
    }
    // campanhas
    $cr = []; foreach (q('SELECT campaign_id, reach FROM fb_monthly_campaign WHERE account_id = ? AND month = ?', [$acc, $m]) as $x) $cr[$x['campaign_id']] = (int)$x['reach'];
    $g = []; foreach ($rs as $r) { $g[$r['campaign_id'] ?? $r['campaign_name']][] = $r; }
    $camps = []; $names = [];
    foreach ($g as $cid => $grs) {
      $s = $sumRows($grs); if ($s['spend'] <= 0) continue;
      $name = (string)$grs[0]['campaign_name']; $names[$name] = ($names[$name] ?? 0) + 1;
      $reach = $cr[$cid] ?? 0;
      $camps[] = [$name, camp_type($name, $grs[0]['objective'], (int)$s['conversations']), round($s['spend'], 2), $reach, (int)$s['impressions'],
        $reach ? $s['impressions'] / $reach : 0, (int)$s['post_engagement'], (int)$s['reactions'], (int)$s['comments'], (int)$s['saves'],
        (int)$s['shares'], (int)$s['thruplay'], (int)$s['link_clicks'], (int)$s['profile_visits'], (int)$s['conversations']];
    }
    $seen = [];
    foreach ($camps as &$cp) { if ($names[$cp[0]] > 1) { $seen[$cp[0]] = ($seen[$cp[0]] ?? 0) + 1; $cp[0] .= ' (' . $seen[$cp[0]] . ')'; } }
    unset($cp);
    // anúncios
    $ar = [];
    foreach (q('SELECT campaign_id, ad_name, SUM(reach) AS reach FROM fb_monthly_ad WHERE account_id = ? AND month = ? GROUP BY campaign_id, ad_name', [$acc, $m]) as $x)
      $ar[$x['campaign_id'] . '|' . $x['ad_name']] = (int)$x['reach'];
    $ga = []; foreach ($rs as $r) { $ga[($r['campaign_id'] ?? '') . '|' . $r['ad_name']][] = $r; }
    $ads = [];
    foreach ($ga as $key => $grs) {
      $s = $sumRows($grs); if ($s['spend'] <= 0) continue;
      $urls = array_count_values(array_filter(array_map(fn($r) => (string)$r['permalink'], $grs)));
      arsort($urls); $reach = $ar[$key] ?? 0;
      $ads[] = [(string)$grs[0]['campaign_name'], (string)$grs[0]['ad_name'], round($s['spend'], 2), $reach, (int)$s['impressions'],
        $reach ? $s['impressions'] / $reach : 0, (int)$s['post_engagement'], (int)$s['reactions'], (int)$s['comments'], (int)$s['saves'],
        (int)$s['shares'], (int)$s['video_views'], (int)$s['thruplay'], (int)$s['profile_visits'], (string)(array_key_first($urls) ?? ''),
        (int)$s['link_clicks'], (int)$s['conversations']];
    }
    usort($ads, fn($x, $y) => $y[6] <=> $x[6]);
    $ag = array_map(fn($x) => [$x['age'], $x['gender'], (float)$x['spend'], (int)$x['reach'], (int)$x['impressions'], (int)$x['post_engagement']],
      q('SELECT * FROM fb_monthly_age_gender WHERE account_id = ? AND month = ? ORDER BY age, gender', [$acc, $m]));
    $pl = array_map(fn($x) => [$x['platform'], $x['position'], (float)$x['spend'], (int)$x['reach'], (int)$x['impressions'], (int)$x['post_engagement']],
      q('SELECT * FROM fb_monthly_placement WHERE account_id = ? AND month = ?', [$acc, $m]));
    // diário
    $nd = (int)date('t', strtotime($m . '-01'));
    if ($m === substr($lastDay, 0, 7)) $nd = (int)substr($lastDay, 8, 2);
    $daily = [];
    for ($d = 1; $d <= $nd; $d++) {
      $dd = sprintf('%s-%02d', $m, $d);
      $s = $sumRows(array_filter($rs, fn($r) => substr((string)$r['date'], 0, 10) === $dd));
      $daily[] = [$d, round($s['spend'], 2), $s['reach_sum'], (int)$s['post_engagement'], (int)$s['conversations']];
    }
    // Instagram
    $I = null; $posts = [];
    if ($ig) {
      $im = q1('SELECT * FROM ig_monthly WHERE ig_account_id = ? AND month = ?', [$ig, $m]);
      if ($im) $I = ['reach' => (int)$im['reach'], 'views' => (int)$im['views'], 'interactions' => (int)$im['interactions'], 'likes' => (int)$im['likes'],
        'comments' => (int)$im['comments'], 'shares' => (int)$im['shares'], 'saves' => (int)$im['saves'], 'engaged' => (int)$im['engaged'],
        'follows' => (int)$im['follows'], 'unfollows' => (int)$im['unfollows']];
      foreach (q('SELECT * FROM ig_media WHERE ig_account_id = ? AND published_at >= ? AND published_at < ? ORDER BY published_at',
        [$ig, $m . '-01 03:00:00', date('Y-m-d', strtotime($m . '-01 +1 month')) . ' 03:00:00']) as $p) {
        $ts = (new DateTime($p['published_at'], new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('America/Sao_Paulo'));
        $type = $p['product_type'] === 'REELS' ? 'REELS' : ($p['media_type'] === 'CAROUSEL_ALBUM' ? 'CARROSSEL' : 'IMAGEM');
        $posts[] = [$ts->format('d/m'), $type, post_title($p['caption']), (int)$p['reach'], (int)$p['views'], (int)$p['likes'], (int)$p['comments'],
          (int)$p['saves'], (int)$p['shares'], (int)$p['interactions'], (string)$p['permalink']];
      }
    }
    $M[$m] = ['acc' => $A, 'camps' => $camps, 'ads' => $ads, 'ag' => $ag, 'pl' => $pl, 'daily' => $daily, 'ig' => $I, 'posts' => $posts, 'ndays' => $nd];
    $wpp = 0.0; $wconv = 0; foreach ($camps as $cp) if ($cp[1] === 'WPP') { $wpp += $cp[2]; $wconv += $cp[14]; }
    $top = null; foreach ($posts as $p) if (!$top || $p[9] > $top[9]) $top = $p;
    $S[$m] = ['spend' => $A['spend'] ?? 0, 'areach' => $A['reach'] ?? 0, 'impr' => $A['impr'] ?? 0, 'eng' => $A['eng'] ?? 0,
      'ainter' => $A ? $A['react'] + $A['comm'] + $A['save'] + $A['share'] : 0, 'prof' => $A['prof'] ?? 0, 'clicks' => $A['clicks'] ?? 0,
      'conv' => $A['conv'] ?? 0, 'cpm' => $A['cpm'] ?? null, 'freq' => $A['freq'] ?? null, 'cpe' => $A && $A['eng'] ? $A['spend'] / $A['eng'] : null,
      'wpp' => $wpp, 'cpconv' => $wconv ? $wpp / $wconv : null, 'days' => count(array_filter($daily, fn($d) => $d[1] > 0)),
      'ireach' => $I['reach'] ?? null, 'views' => $I['views'] ?? null, 'iinter' => $I['interactions'] ?? null, 'likes' => $I['likes'] ?? null,
      'comments' => $I['comments'] ?? null, 'shares' => $I['shares'] ?? null, 'saves' => $I['saves'] ?? null, 'engaged' => $I['engaged'] ?? null,
      'fol' => $I['follows'] ?? null, 'unf' => $I['unfollows'] ?? null, 'net' => $I ? $I['follows'] - $I['unfollows'] : null,
      'posts' => count($posts), 'pinter' => array_sum(array_map(fn($p) => $p[9], $posts)), 'top' => $top[2] ?? '', 'topi' => $top[9] ?? 0];
  }

  $F = []; $CT = []; $CO = []; $NOW = 0;
  if ($ig) {
    foreach (q('SELECT age, gender, followers FROM ig_followers_age_gender WHERE ig_account_id = ?', [$ig]) as $x) {
      $i = ['F' => 0, 'M' => 1][$x['gender']] ?? 2; $F[$x['age']] ??= [0, 0, 0]; $F[$x['age']][$i] += (int)$x['followers'];
    }
    ksort($F);
    $CT = array_map(fn($x) => [$x['city'], (int)$x['followers']], q('SELECT city, followers FROM ig_followers_city WHERE ig_account_id = ? ORDER BY followers DESC LIMIT 8', [$ig]));
    $CT = array_map(fn($x) => [preg_replace('/,.*$/', '', $x[0]), $x[1]], $CT);
    $CO = array_map(fn($x) => [$x['country'], (int)$x['followers']], q('SELECT country, followers FROM ig_followers_country WHERE ig_account_id = ? ORDER BY followers DESC LIMIT 5', [$ig]));
    $NOW = (int)(q1('SELECT followers_count FROM ig_profile WHERE ig_account_id = ?', [$ig])['followers_count'] ?? 0);
  }
  // Dados diários por anúncio para o filtro de datas (inclui até 3 meses antes do painel, para comparar com o período anterior)
  $from = date('Y-m-01', strtotime($first . ' -3 months'));
  $CI = []; $CAMPS = []; $AI = []; $ADS = []; $DAY = []; $wppSpend = 0.0; $allSpend = 0.0; $campConv = [];
  $drows = q('SELECT * FROM fb_daily WHERE account_id = ? AND date >= ? AND date <= ? ORDER BY date', [$acc, $from, $lastDay]);
  foreach ($drows as $r) { $k = (string)($r['campaign_id'] ?: $r['campaign_name']); $campConv[$k] = ($campConv[$k] ?? 0) + (int)$r['conversations']; }
  foreach ($drows as $r) {
    $ck = (string)($r['campaign_id'] ?: $r['campaign_name']);
    if (!isset($CI[$ck])) { $CI[$ck] = count($CAMPS); $CAMPS[] = [(string)$r['campaign_name'], camp_type((string)$r['campaign_name'], $r['objective'], $campConv[$ck])]; }
    $ci = $CI[$ck];
    $ak = $ck . '|' . $r['ad_name'];
    if (!isset($AI[$ak])) { $AI[$ak] = count($ADS); $ADS[] = [(string)$r['ad_name'], $ci, '']; }
    $ai = $AI[$ak];
    if ($r['permalink'] && !$ADS[$ai][2]) $ADS[$ai][2] = (string)$r['permalink'];
    $sp = round((float)$r['spend'], 2);
    if ((string)$r['date'] >= $first) { $allSpend += $sp; if ($CAMPS[$ci][1] === 'WPP') $wppSpend += $sp; }
    $DAY[] = [substr((string)$r['date'], 0, 10), $ci, $ai, $sp, (int)$r['impressions'], (int)$r['post_engagement'], (int)$r['reactions'], (int)$r['comments'],
      (int)$r['saves'], (int)$r['shares'], (int)$r['video_views'], (int)$r['thruplay'], (int)$r['link_clicks'], (int)$r['profile_visits'], (int)$r['conversations']];
  }
  $focus = (string)($c['focus'] ?? '');
  if (!in_array($focus, ['whatsapp', 'instagram', 'balanced'], true)) $focus = ($allSpend > 0 && $wppSpend / $allSpend >= 0.5) ? 'whatsapp' : ($ig ? 'instagram' : 'balanced');
  $MR = []; foreach ($months as $m) $MR[$m] = (int)(q1('SELECT reach FROM fb_monthly_account WHERE account_id = ? AND month = ?', [$acc, $m])['reach'] ?? 0);

  return ['KEYS' => $months, 'M' => $M, 'S' => $S, 'F' => $F, 'CT' => $CT, 'CO' => $CO, 'NOW' => $NOW, 'LAST' => $lastDay, 'IG' => (bool)$ig,
    'FIRST' => $first, 'FROM' => $from, 'DAY' => $DAY, 'CAMPS' => $CAMPS, 'ADS' => $ADS, 'FOCUS' => $focus, 'MREACH' => $MR];
}

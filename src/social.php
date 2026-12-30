<?php
declare(strict_types=1);
// Dados do painel de social media (Instagram orgânico)

function build_social(array $c): array {
  require_once __DIR__ . '/stract.php';
  $ig = (string)$c['ig_account_id'];
  [$months, $yday] = report_months($c);
  $br = new DateTimeZone('America/Sao_Paulo'); $utc = new DateTimeZone('UTC');

  $pr = q1('SELECT * FROM ig_profile WHERE ig_account_id = ?', [$ig]) ?: [];
  $PROFILE = ['name' => $pr['name'] ?? $c['name'], 'user' => $c['ig_username'] ?: '', 'followers' => (int)($pr['followers_count'] ?? 0),
    'following' => (int)($pr['following'] ?? 0), 'media' => (int)($pr['media_count'] ?? 0), 'bio' => (string)($pr['bio'] ?? ''),
    'pic' => thumb_url('perfil_' . $ig, $pr['picture'] ?? null)];

  $MON = [];
  foreach (q('SELECT * FROM ig_monthly WHERE ig_account_id = ? AND month >= ? ORDER BY month', [$ig, $months[0]]) as $r) {
    if (!in_array($r['month'], $months, true)) continue;
    $MON[$r['month']] = array_map('intval', array_intersect_key($r, array_flip(['reach', 'views', 'interactions', 'likes', 'comments', 'shares', 'saves', 'engaged', 'follows', 'unfollows', 'profile_views', 'taps'])))
      + ['tapsBy' => $r['taps_json'] ? json_decode((string)$r['taps_json'], true) : null];
  }
  $PER = [];
  foreach (q('SELECT * FROM ig_period WHERE ig_account_id = ?', [$ig]) as $r) {
    $PER[$r['kind']] = ['since' => $r['since'], 'until' => $r['until'], 'tapsBy' => $r['taps_json'] ? json_decode((string)$r['taps_json'], true) : null]
      + array_map('intval', array_intersect_key($r, array_flip(['reach', 'views', 'interactions', 'likes', 'comments', 'shares', 'saves', 'engaged', 'follows', 'unfollows', 'profile_views', 'taps'])));
  }

  $POSTS = []; $STORIES = [];
  $since = (new DateTime($months[0] . '-01 00:00', $br))->setTimezone($utc)->format('Y-m-d H:i:s');
  foreach (q('SELECT * FROM ig_media WHERE ig_account_id = ? AND published_at >= ? ORDER BY published_at DESC', [$ig, $since]) as $r) {
    $d = (new DateTime($r['published_at'], $utc))->setTimezone($br);
    $pt = (string)$r['product_type']; $mt = (string)$r['media_type'];
    $fmt = $pt === 'REELS' ? 'reels' : ($pt === 'STORY' ? 'story' : ($mt === 'CAROUSEL_ALBUM' ? 'carrossel' : ($mt === 'VIDEO' ? 'video' : 'imagem')));
    $p = ['id' => (string)$r['media_id'], 'd' => $d->format('Y-m-d H:i'), 'f' => $fmt, 'cap' => (string)$r['caption'], 'url' => (string)$r['permalink'],
      'th' => thumb_url((string)$r['media_id'], $r['thumb'] ?? null),
      'reach' => (int)$r['reach'], 'views' => (int)$r['views'], 'likes' => (int)$r['likes'], 'comments' => (int)$r['comments'], 'saves' => (int)$r['saves'],
      'shares' => (int)$r['shares'], 'inter' => (int)$r['interactions'], 'reposts' => (int)($r['reposts'] ?? 0), 'follows' => (int)($r['follows'] ?? 0),
      'pv' => (int)($r['profile_visits'] ?? 0), 'skip' => $r['skip_rate'] !== null ? (float)$r['skip_rate'] : null, 'aw' => $r['avg_watch'] !== null ? (int)$r['avg_watch'] : null,
      'wt' => $r['watch_total'] !== null ? (int)$r['watch_total'] : null, 'cross' => (int)($r['crossposted'] ?? 0), 'replies' => (int)($r['replies'] ?? 0),
      'links' => (int)($r['link_clicks'] ?? 0), 'nav' => $r['nav'] ? json_decode((string)$r['nav'], true) : null];
    if ($fmt === 'story') $STORIES[] = $p; else $POSTS[] = $p;
  }

  // seguidores online: média por dia da semana × hora (horário de Brasília)
  $ON = [];
  foreach (q('SELECT date, hour, followers FROM ig_online WHERE ig_account_id = ? AND date >= ?', [$ig, date('Y-m-d', strtotime($yday . ' -30 days'))]) as $r) {
    $w = (int)date('w', strtotime($r['date'])); $h = (int)$r['hour'];
    $ON[$w][$h][] = (int)$r['followers'];
  }
  $ONLINE = [];
  foreach ($ON as $w => $hs) foreach ($hs as $h => $vals) $ONLINE[] = [$w, $h, (int)round(array_sum($vals) / count($vals))];

  $AUD = ['followers' => ['age_gender' => [], 'city' => [], 'country' => []], 'reached' => ['age_gender' => [], 'city' => [], 'country' => []], 'engaged' => ['age_gender' => [], 'city' => [], 'country' => []]];
  foreach (q('SELECT age, gender, followers FROM ig_followers_age_gender WHERE ig_account_id = ?', [$ig]) as $r) $AUD['followers']['age_gender'][] = [$r['age'], $r['gender'], (int)$r['followers']];
  foreach (q('SELECT city, followers FROM ig_followers_city WHERE ig_account_id = ? ORDER BY followers DESC LIMIT 10', [$ig]) as $r) $AUD['followers']['city'][] = [preg_replace('/,.*$/', '', (string)$r['city']), (int)$r['followers']];
  foreach (q('SELECT country, followers FROM ig_followers_country WHERE ig_account_id = ? ORDER BY followers DESC LIMIT 8', [$ig]) as $r) $AUD['followers']['country'][] = [$r['country'], (int)$r['followers']];
  foreach (q('SELECT kind, dim, k1, k2, value FROM ig_audience WHERE ig_account_id = ? ORDER BY value DESC', [$ig]) as $r) {
    if (!isset($AUD[$r['kind']][$r['dim']])) continue;
    $AUD[$r['kind']][$r['dim']][] = $r['dim'] === 'age_gender' ? [$r['k1'], $r['k2'], (int)$r['value']] : [$r['dim'] === 'city' ? preg_replace('/,.*$/', '', (string)$r['k1']) : $r['k1'], (int)$r['value']];
  }
  foreach (['reached', 'engaged'] as $k) foreach (['city' => 10, 'country' => 8] as $d => $n) $AUD[$k][$d] = array_slice($AUD[$k][$d], 0, $n);

  return ['KEYS' => $months, 'LAST' => $yday, 'TODAY' => (new DateTime('now', $br))->format('Y-m-d'), 'PROFILE' => $PROFILE, 'MON' => $MON, 'PER' => $PER, 'POSTS' => $POSTS, 'STORIES' => $STORIES, 'ONLINE' => $ONLINE, 'AUD' => $AUD];
}

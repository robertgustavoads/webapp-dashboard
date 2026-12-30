<?php
declare(strict_types=1);

function cfg(): array {
  static $c = null;
  if ($c === null) {
    $f = __DIR__ . '/../config.php';
    if (!is_file($f)) { http_response_code(500); exit('Falta o arquivo config.php no servidor. Copie config.sample.php e preencha.'); }
    $c = require $f;
  }
  return $c;
}

function db(): PDO {
  static $pdo = null;
  if ($pdo === null) {
    $c = cfg();
    $pdo = new PDO($c['db_dsn'], $c['db_user'] ?? null, $c['db_pass'] ?? null, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  }
  return $pdo;
}

function q(string $sql, array $p = []): array { $s = db()->prepare($sql); $s->execute($p); return $s->fetchAll(); }
function q1(string $sql, array $p = []): ?array { $r = q($sql, $p); return $r[0] ?? null; }
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function slugify(string $s): string {
  $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
  $s = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $s));
  return trim($s, '-');
}

function csrf_token(): string {
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
  return $_SESSION['csrf'];
}
function csrf_check(): void {
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Sessão expirada. Volte e tente de novo.'); }
}

// Cria as tabelas na primeira execução (lê sql/schema.sql)
function run_sql_file(string $f): void {
  $sql = preg_replace('/--[^\n]*/', '', (string)file_get_contents($f));
  foreach (array_filter(array_map('trim', explode(';', $sql))) as $st) db()->exec($st);
}
function ensure_schema(): void {
  $fresh = false;
  try { db()->query('SELECT 1 FROM stract_fb_accounts LIMIT 1'); } catch (Throwable $e) { run_sql_file(__DIR__ . '/../sql/schema.sql'); $fresh = true; }
  // atualizações do banco, uma vez cada
  $v = (int)(q1("SELECT v FROM settings WHERE k = 'schema_v'")['v'] ?? 0);
  if ($v < 2) {
    if (!$fresh) {
      try { db()->exec('ALTER TABLE clients ADD COLUMN stract_key VARCHAR(60) NULL'); } catch (Throwable $e) {}
      try { db()->exec('ALTER TABLE ig_followers_country MODIFY country VARCHAR(80) NOT NULL'); } catch (Throwable $e) {}
    }
    run_sql_file(__DIR__ . '/../sql/seed_ig_history.sql');
    q("REPLACE INTO settings (k, v) VALUES ('schema_v', '2')");
  }
  if ($v < 3) {
    foreach (['stract_fb_accounts', 'stract_ig_accounts'] as $t) { try { db()->exec("ALTER TABLE $t ADD COLUMN owner VARCHAR(40) NULL"); } catch (Throwable $e) {} }
    q("REPLACE INTO settings (k, v) VALUES ('schema_v', '3')");
  }
  if ($v < 4) {
    foreach (['stract_fb_accounts', 'stract_ig_accounts'] as $t) { try { db()->exec("ALTER TABLE $t MODIFY owner VARCHAR(255) NULL"); } catch (Throwable $e) {} }
    q("DELETE FROM settings WHERE k = 'accounts_at'");
    q("REPLACE INTO settings (k, v) VALUES ('schema_v', '4')");
  }
  if ($v < 5) {
    // remove espaços digitados nos IDs de conta
    db()->exec("UPDATE clients SET fb_account_id = REPLACE(fb_account_id, ' ', ''), ig_account_id = REPLACE(ig_account_id, ' ', '')");
    foreach (['fb_daily', 'fb_monthly_account', 'fb_monthly_campaign', 'fb_monthly_ad', 'fb_monthly_age_gender', 'fb_monthly_placement'] as $t)
      try { db()->exec("UPDATE IGNORE $t SET account_id = REPLACE(account_id, ' ', '') WHERE account_id LIKE '% %'"); } catch (Throwable $e) {}
    q("REPLACE INTO settings (k, v) VALUES ('schema_v', '5')");
  }
  if ($v < 6) {
    try { db()->exec("ALTER TABLE clients ADD COLUMN focus VARCHAR(20) NULL"); } catch (Throwable $e) {}
    q("REPLACE INTO settings (k, v) VALUES ('schema_v', '6')");
  }
  if ($v < 7) {
    // painel de social media (Instagram orgânico)
    foreach (["ALTER TABLE clients ADD COLUMN panel VARCHAR(20) NULL",
      "ALTER TABLE ig_media ADD COLUMN thumb VARCHAR(1000) NULL, ADD COLUMN reposts INT DEFAULT 0, ADD COLUMN follows INT DEFAULT 0, ADD COLUMN profile_visits INT DEFAULT 0, ADD COLUMN skip_rate DECIMAL(6,2) NULL, ADD COLUMN avg_watch INT NULL, ADD COLUMN watch_total BIGINT NULL, ADD COLUMN crossposted INT DEFAULT 0, ADD COLUMN replies INT DEFAULT 0, ADD COLUMN link_clicks INT DEFAULT 0, ADD COLUMN nav TEXT NULL",
      "ALTER TABLE ig_monthly ADD COLUMN profile_views INT DEFAULT 0",
      "ALTER TABLE ig_profile ADD COLUMN following INT DEFAULT 0, ADD COLUMN media_count INT DEFAULT 0, ADD COLUMN name VARCHAR(160) NULL, ADD COLUMN picture VARCHAR(1000) NULL, ADD COLUMN bio TEXT NULL"] as $st) { try { db()->exec($st); } catch (Throwable $e) {} }
    run_sql_file(__DIR__ . '/../sql/schema_social.sql');
    q("REPLACE INTO settings (k, v) VALUES ('schema_v', '7')");
  }
  if ($v < 8) {
    foreach (["ALTER TABLE ig_period ADD COLUMN taps INT DEFAULT 0, ADD COLUMN taps_json TEXT NULL", "ALTER TABLE ig_monthly ADD COLUMN taps INT DEFAULT 0, ADD COLUMN taps_json TEXT NULL"] as $st) { try { db()->exec($st); } catch (Throwable $e) {} }
    q("REPLACE INTO settings (k, v) VALUES ('schema_v', '8')");
  }
}

// Listas de contas do Stract (vazias até a extração de contas rodar)
function stract_lists(): array {
  try {
    return [q('SELECT account_id, name FROM stract_fb_accounts ORDER BY name'), q('SELECT ig_account_id, username FROM stract_ig_accounts ORDER BY username')];
  } catch (Throwable $e) { return [[], []]; }
}
function ig_id_from_username(string $u): ?string {
  try { $r = q1('SELECT ig_account_id FROM stract_ig_accounts WHERE LOWER(username) = LOWER(?)', [ltrim($u, '@')]); return $r['ig_account_id'] ?? null; }
  catch (Throwable $e) { return null; }
}
function fb_id_from_input(string $v): string {
  $v = trim($v);
  if (preg_match('/^act_?\s*\d[\d\s]*$/i', $v) || preg_match('/^[\d\s]+$/', $v)) $v = preg_replace('/\s+/', '', $v);
  if ($v === '' || preg_match('/^act_\d+$/', $v)) return $v;
  if (preg_match('/^\d+$/', $v)) return 'act_' . $v;
  try { $r = q1('SELECT account_id FROM stract_fb_accounts WHERE LOWER(name) = LOWER(?)', [$v]); return $r['account_id'] ?? $v; }
  catch (Throwable $e) { return $v; }
}

<?php
declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';
require __DIR__ . '/src/report.php';
require __DIR__ . '/src/stract.php';

function base_url(string $p = ''): string {
  $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
  return $dir . '/' . ltrim($p, '/');
}

$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
$dir = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if ($dir !== '' && str_starts_with($path, $dir)) $path = trim(substr($path, strlen($dir)), '/');

// ---------- área de cadastro ----------
if ($path === '' || $path === 'admin' || $path === 'admin/step') {
  session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => !empty($_SERVER['HTTPS'])]);
  $c = cfg(); $msg = null; ensure_schema();
  if (isset($_GET['logout'])) { $_SESSION = []; session_destroy(); header('Location: ' . base_url('admin')); exit; }
  $hash = (string)($c['admin_pass_hash'] ?? '');
  if ($hash === '') $hash = (string)(q1("SELECT v FROM settings WHERE k = 'admin_pass_hash'")['v'] ?? '');
  if (empty($_SESSION['admin']) && $hash === '') {
    // primeiro acesso: cria a senha do admin
    if (($_POST['action'] ?? '') === 'setup') {
      csrf_check();
      $p1 = (string)($_POST['pass'] ?? ''); $p2 = (string)($_POST['pass2'] ?? '');
      if (strlen($p1) < 8 || $p1 !== $p2) $msg = '!A senha precisa ter 8 caracteres ou mais, igual nos dois campos.';
      else { q("INSERT INTO settings (k, v) VALUES ('admin_pass_hash', ?)", [password_hash($p1, PASSWORD_DEFAULT)]); session_regenerate_id(true); $_SESSION['admin'] = 1; header('Location: ' . base_url('admin')); exit; }
    }
    $mode = 'setup'; $clients = []; $edit = null;
    require __DIR__ . '/views/admin.php'; exit;
  }
  if (empty($_SESSION['admin'])) {
    if (($_POST['action'] ?? '') === 'login') {
      csrf_check();
      $ok = hash_equals((string)($c['admin_user'] ?? 'admin'), (string)($_POST['user'] ?? '')) && password_verify((string)($_POST['pass'] ?? ''), $hash);
      if ($ok) { session_regenerate_id(true); $_SESSION['admin'] = 1; header('Location: ' . base_url('admin')); exit; }
      sleep(1); $msg = '!Usuário ou senha incorretos.';
    }
    $mode = 'login'; $clients = []; $edit = null;
    require __DIR__ . '/views/admin.php'; exit;
  }
  if ($path === 'admin/step') {
    csrf_check();
    header('Content-Type: application/json; charset=utf-8');
    $sc = q1('SELECT * FROM clients WHERE id = ?', [(int)($_POST['id'] ?? 0)]);
    echo json_encode($sc ? queue_step($sc) : ['done' => true, 'i' => 0, 'total' => 0], JSON_UNESCAPED_UNICODE); exit;
  }
  if (($_POST['action'] ?? '') === 'save') {
    csrf_check();
    $name = trim((string)$_POST['name']); $slug = slugify(trim((string)($_POST['slug'] ?? '')) ?: $name);
    $f = [
      'name' => $name, 'slug' => $slug, 'fb_account_id' => fb_id_from_input((string)$_POST['fb_account_id']),
      'ig_account_id' => preg_replace('/\s+/', '', (string)($_POST['ig_account_id'] ?? '')) ?: null, 'ig_username' => ltrim(trim((string)($_POST['ig_username'] ?? '')), '@') ?: null,
      'currency' => in_array($_POST['currency'] ?? '', ['BRL', 'EUR', 'USD'], true) ? $_POST['currency'] : 'BRL',
      'color_primary' => preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['color_primary'] ?? '') ? $_POST['color_primary'] : '#0b0b0b',
      'color_accent' => preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['color_accent'] ?? '') ? $_POST['color_accent'] : '#e59601',
      'start_month' => preg_match('/^\d{4}-\d{2}$/', $_POST['start_month'] ?? '') ? $_POST['start_month'] : null,
      'focus' => in_array($_POST['focus'] ?? '', ['whatsapp', 'instagram', 'balanced'], true) ? $_POST['focus'] : null,
      'panel' => ($_POST['panel'] ?? '') === 'social' ? 'social' : 'midia',
      'active' => ($_POST['active'] ?? '1') === '1' ? 1 : 0,
    ];
    if (!$f['ig_account_id'] && $f['ig_username']) $f['ig_account_id'] = ig_id_from_username($f['ig_username']);
    $igMissing = $f['ig_username'] && !$f['ig_account_id'];
    if ($name === '' || $slug === '' || in_array($slug, ['admin', 'thumbs'], true)) $msg = '!Preencha o nome do cliente.';
    elseif ($f['panel'] === 'midia' && $f['fb_account_id'] === '') $msg = '!Preencha a conta de anúncios (ou escolha o painel de social media).';
    elseif ($f['panel'] === 'social' && !$f['ig_account_id']) $msg = '!O painel de social media precisa do @ do Instagram conectado no Stract.';
    else {
      $id = (int)($_POST['id'] ?? 0);
      $dup = q1('SELECT id FROM clients WHERE slug = ? AND id <> ?', [$slug, $id]);
      if ($dup) $msg = '!Já existe um cliente com esse endereço de link.';
      elseif ($id) { $f['id'] = $id; q('UPDATE clients SET name=:name, slug=:slug, fb_account_id=:fb_account_id, ig_account_id=:ig_account_id, ig_username=:ig_username, currency=:currency, color_primary=:color_primary, color_accent=:color_accent, start_month=:start_month, focus=:focus, panel=:panel, active=:active WHERE id=:id', $f); $msg = 'Cliente atualizado.' . ($igMissing ? ' Não achei o @ na lista do Stract; confira se o perfil está conectado lá.' : ''); }
      else {
        q('INSERT INTO clients (name, slug, fb_account_id, ig_account_id, ig_username, currency, color_primary, color_accent, start_month, focus, panel, active) VALUES (:name,:slug,:fb_account_id,:ig_account_id,:ig_username,:currency,:color_primary,:color_accent,:start_month,:focus,:panel,:active)', $f);
        $nc = q1('SELECT * FROM clients WHERE slug = ?', [$slug]);
        if (stract_key_set()) { queue_start($nc, true); $_SESSION['flash'] = 'Cliente cadastrado. Buscando os dados no Stract…' . ($igMissing ? ' Não achei o @ na lista do Stract; confira se o perfil está conectado lá.' : ''); header('Location: ' . base_url('admin?run=' . $nc['id'])); exit; }
        $msg = 'Cliente cadastrado. O link já está na lista.' . ($igMissing ? ' Não achei o @ na lista do Stract; confira se o perfil está conectado lá.' : '');
      }
    }
  }
  if (($_POST['action'] ?? '') === 'sync') {
    csrf_check();
    $sc = q1('SELECT * FROM clients WHERE id = ?', [(int)($_POST['id'] ?? 0)]);
    if ($sc && stract_key_set()) { queue_start($sc, ($_POST['full'] ?? '') === '1'); header('Location: ' . base_url('admin?run=' . $sc['id'])); exit; }
    if ($sc) $msg = '!Falta a chave do Stract no config.php (stract_api_key).';
  }
  if (!$msg && !empty($_SESSION['flash'])) { $msg = $_SESSION['flash']; }
  unset($_SESSION['flash']);
  $mode = 'list';
  $run = isset($_GET['run']) ? q1('SELECT * FROM clients WHERE id = ?', [(int)$_GET['run']]) : null;
  $stract = null;
  if (stract_key_set()) {
    if (empty($_SESSION['stract_me']) || $_SESSION['stract_me'][0] < time() - 600) {
      try { $me = stract_req('GET', '/me', null, 20)['data'] ?? []; $_SESSION['stract_me'] = [time(), $me, null]; }
      catch (Throwable $e) { $_SESSION['stract_me'] = [time(), null, $e->getMessage()]; }
    }
    $stract = $_SESSION['stract_me'];
    if ($stract[1]) { try { stract_refresh_accounts(); } catch (Throwable $e) {} }
  }
  $synced = [];
  foreach (q("SELECT k, v FROM settings WHERE k LIKE 'sync\\_%'") as $x) $synced[(int)substr($x['k'], 5)] = (int)$x['v'];
  [$fbList, $igList] = stract_lists();
  $clients = q('SELECT * FROM clients ORDER BY name');
  $edit = isset($_GET['edit']) ? q1('SELECT * FROM clients WHERE id = ?', [(int)$_GET['edit']]) : null;
  require __DIR__ . '/views/admin.php'; exit;
}

// ---------- painel do cliente ----------
if (!preg_match('/^[a-z0-9-]+$/', $path)) { http_response_code(404); exit('Página não encontrada.'); }
$client = q1('SELECT * FROM clients WHERE slug = ? AND active = 1', [$path]);
if (!$client) { http_response_code(404); exit('Página não encontrada.'); }
ensure_schema();
$agency = cfg()['agency'] ?? '';
header('Cache-Control: no-store');
if (($client['panel'] ?? '') === 'social') { require __DIR__ . '/src/social.php'; $R = build_social($client); require __DIR__ . '/views/social.php'; exit; }
$R = build_report($client);
require __DIR__ . '/views/dashboard.php';

<?php
declare(strict_types=1);
// Rotina diária: atualiza todos os clientes ativos (mês anterior e atual).
// No cPanel → Cron Jobs, uma vez por dia (ex.: 06:00):
//   php /home4/mmcasi53/dashboard.devbus.com.br/painel/src/cron.php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/report.php';
require __DIR__ . '/stract.php';
date_default_timezone_set('America/Sao_Paulo');
ensure_schema();
stract_refresh_accounts(true);
foreach (q('SELECT * FROM clients WHERE active = 1 ORDER BY id') as $c) {
  $t = time();
  $err = queue_run_all($c, false);
  echo date('Y-m-d H:i:s') . ' ' . $c['slug'] . ' em ' . (time() - $t) . 's' . ($err ? ' com avisos: ' . implode(' | ', $err) : ' ok') . "\n";
}

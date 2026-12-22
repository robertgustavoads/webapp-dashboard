<?php
// Copie este arquivo para config.php no servidor e preencha.
// config.php NÃO vai para o GitHub (está no .gitignore).
return [
  // Banco MySQL da HostGator
  'db_dsn'  => 'mysql:host=localhost;dbname=NOME_DO_BANCO;charset=utf8mb4',
  'db_user' => 'USUARIO_DO_BANCO',
  'db_pass' => 'SENHA_DO_BANCO',

  // Login da área de cadastro (/admin).
  // Gere o hash com: php -r "echo password_hash('SUA_SENHA', PASSWORD_DEFAULT);"
  'admin_user' => 'admin',
  'admin_pass_hash' => '',

  // Nome da agência no rodapé dos painéis
  'agency' => 'Bus Digital',
];

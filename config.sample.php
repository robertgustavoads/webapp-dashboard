<?php
// Copie este arquivo para config.php no servidor e preencha.
// config.php NÃO vai para o GitHub (está no .gitignore).
return [
  // Banco MySQL da HostGator
  'db_dsn'  => 'mysql:host=localhost;dbname=NOME_DO_BANCO;charset=utf8mb4',
  'db_user' => 'USUARIO_DO_BANCO',
  'db_pass' => 'SENHA_DO_BANCO',

  // Login da área de cadastro (/admin). A senha é criada no primeiro acesso a /admin.
  'admin_user' => 'admin',

  // Chave da API do Stract (hub.stract.to → Desenvolvedores → Nova chave, permissão de leitura)
  'stract_api_key' => '',

  // Nome da agência no rodapé dos painéis
  'agency' => 'Bus Digital',
];

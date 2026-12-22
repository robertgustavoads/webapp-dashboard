# Painel de clientes · Bus Digital

App em PHP que gera um painel de mídia (Meta Ads + Instagram) para cada cliente cadastrado,
lendo os dados que o Stract grava num banco MySQL.

- `/admin` → login e cadastro de clientes (nome, conta de anúncios, Instagram, cores).
- `/nome-do-cliente` → painel do cliente (capa comparativa + uma aba por mês).

## Instalação na HostGator (uma vez)

1. **Banco**: no cPanel → Bancos de dados MySQL, crie um banco e um usuário com todos os privilégios.
   As tabelas são criadas sozinhas no primeiro acesso a `/admin`.
2. **Acesso remoto**: no cPanel → MySQL remoto, libere os IPs do Stract (ou `%`, se o Stract não informar IPs fixos).
3. **Configuração**: na pasta do subdomínio, copie `config.sample.php` para `config.php` e preencha
   banco, usuário e senha do banco. A senha do admin é criada no primeiro acesso a `/admin`.
   O `config.php` fica só no servidor; ele não vai para o GitHub.
4. **Publicação automática**: no GitHub → Settings → Secrets and variables → Actions, crie:
   - `FTP_SERVER` (ex.: ftp.devbus.com.br)
   - `FTP_USERNAME` e `FTP_PASSWORD` (uma conta FTP do cPanel)
   - `FTP_DIR` (pasta do subdomínio, terminando em `/`, ex.: `/dashboard.devbus.com.br/` ou `/public_html/dashboard/`)
   A cada push na branch `main`, o GitHub Actions envia os arquivos por FTP.

## Dados do Stract (API)

O app busca os dados direto na API do Stract (`src/stract.php`). Crie uma chave em hub.stract.to → Desenvolvedores
(permissão de leitura) e coloque no `config.php` do servidor:

```php
'stract_api_key' => 'sth_live_...',
```

- **Cadastrar cliente**: busca todo o período do painel (barra de progresso no admin, 1 a 3 minutos).
- **Botão Atualizar**: busca de novo o mês anterior e o atual.
- **Rotina diária**: no cPanel → Cron Jobs, uma vez por dia:
  `php /home4/mmcasi53/dashboard.devbus.com.br/painel/src/cron.php`

O Instagram não entrega alcance de mais de 30 dias, por isso cada mês é lido do dia 1 ao 30; nos meses de 31 dias o
dia 31 é somado nas métricas que podem ser somadas (visualizações, interações, seguidores). O alcance do Meta é único
por período, por isso vem das consultas mensais e não da soma dos dias.

As tabelas `stract_fb_accounts` e `stract_ig_accounts` são lidas da API uma vez por dia e alimentam o cadastro: você digita o nome da conta ou o @ e o app encontra os IDs.

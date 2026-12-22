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

## Dados do Stract

Para cada cliente, crie extrações agendadas (diárias) com destino ao banco, gravando nas tabelas de `sql/schema.sql`:

| Tabela | Conector | Quebra | Período sugerido |
|---|---|---|---|
| `fb_daily` | Meta Ads | dia × campanha × anúncio | últimos 7 dias (atualiza) |
| `fb_monthly_account` | Meta Ads | mês | mês atual e anterior |
| `fb_monthly_campaign` | Meta Ads | mês × campanha | mês atual e anterior |
| `fb_monthly_ad` | Meta Ads | mês × campanha × anúncio | mês atual e anterior |
| `fb_monthly_age_gender` | Meta Ads | mês × idade × gênero | mês atual e anterior |
| `fb_monthly_placement` | Meta Ads | mês × plataforma × posicionamento | mês atual e anterior |
| `ig_monthly` | Instagram | mês | mês atual e anterior |
| `ig_media` | Instagram | post | últimos 60 dias |
| `ig_followers_*`, `ig_profile` | Instagram | foto do dia | ontem |
| `stract_fb_accounts` | Meta Ads | todas as contas: ID e nome | ontem |
| `stract_ig_accounts` | Instagram | todas as contas: ID e @ | ontem |

O alcance é único por período, por isso vem das tabelas mensais e não da soma dos dias.
Se o Stract gravar com nomes de colunas diferentes, crie VIEWs com os nomes acima.

As tabelas `stract_fb_accounts` e `stract_ig_accounts` alimentam o cadastro: você digita o nome da conta ou o @ e o app encontra os IDs.

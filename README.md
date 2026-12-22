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

Cada cliente tem um conjunto de extrações no Stract com destino ao banco **Banco de Dados APP**, gravando em tabelas `st_<chave>_<tipo>`
(a chave é o endereço do link com `_` no lugar de `-`, ou a primeira palavra dele; ex.: `st_arrendamento_fb_daily`).
Ao abrir o painel, `src/sync.php` copia essas tabelas para as tabelas do app (no máximo a cada 15 minutos; `?atualizar` força).

| Tabela do Stract | Conector | Quebra | Período | Modo |
|---|---|---|---|---|
| `st_<chave>_fb_daily` | Meta Ads | dia × campanha × anúncio | últimos 180 dias | substituir |
| `st_<chave>_fb_m_account` | Meta Ads | mês (Year Month) | últimos 6 meses + atual | substituir |
| `st_<chave>_fb_m_campaign` | Meta Ads | mês × campanha | últimos 6 meses + atual | substituir |
| `st_<chave>_fb_m_ad` | Meta Ads | mês × campanha × anúncio | últimos 6 meses + atual | substituir |
| `st_<chave>_fb_m_age_gender` | Meta Ads | mês × idade × gênero | últimos 6 meses + atual | substituir |
| `st_<chave>_fb_m_placement` | Meta Ads | mês × plataforma × posição | últimos 6 meses + atual | substituir |
| `st_<chave>_ig_month` | Instagram | data da extração | este mês | acrescentar |
| `st_<chave>_ig_engaged` | Instagram | data da extração (contas engajadas sozinha) | este mês | acrescentar |
| `st_<chave>_ig_follows` | Instagram | data da extração × follow_type | este mês | acrescentar |
| `st_<chave>_ig_media` | Instagram | post | últimos 180 dias | substituir |
| `st_<chave>_ig_age_gender`, `_ig_city`, `_ig_country`, `_ig_profile` | Instagram | foto do dia | último dia | substituir |

O Instagram não entrega alcance de mais de 30 dias nem por dia, por isso o mês vem da extração "este mês" gravada todo dia
(vale a leitura mais recente de cada mês, que cobre do dia 1 até a véspera). O alcance do Meta também é único por período,
por isso vem das tabelas mensais e não da soma dos dias.

As tabelas `stract_fb_accounts` e `stract_ig_accounts` alimentam o cadastro: você digita o nome da conta ou o @ e o app encontra os IDs.

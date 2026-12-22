-- Estrutura do banco do painel (MySQL 5.7+ / MariaDB 10.3+)
-- As tabelas fb_* e ig_* recebem os dados das extrações do Stract.
-- As tabelas fb_* e ig_* são preenchidas por src/stract.php (API do Stract).

CREATE TABLE IF NOT EXISTS clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(80) NOT NULL UNIQUE,
  fb_account_id VARCHAR(40) NOT NULL,          -- ex.: act_1532762430813454
  ig_account_id VARCHAR(40) NULL,              -- ex.: 17841455139882297 (opcional)
  ig_username VARCHAR(80) NULL,                -- ex.: arrendamentoportugaloficial
  currency CHAR(3) NOT NULL DEFAULT 'BRL',     -- BRL, EUR, USD
  color_primary CHAR(7) NOT NULL DEFAULT '#0a1464',
  color_accent CHAR(7) NOT NULL DEFAULT '#f6bd2a',
  start_month CHAR(7) NULL,                    -- primeiro mês do painel, ex.: 2026-08 (vazio = últimos 5 meses)
  focus VARCHAR(20) NULL,                      -- whatsapp, instagram, balanced (vazio = automático pelas campanhas)
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARSET=utf8mb4;

-- Meta Ads, um registro por dia x anúncio
CREATE TABLE IF NOT EXISTS fb_daily (
  account_id VARCHAR(40) NOT NULL,
  date DATE NOT NULL,
  campaign_id VARCHAR(40) NULL,
  campaign_name VARCHAR(255) NULL,
  objective VARCHAR(60) NULL,
  ad_name VARCHAR(255) NULL,
  permalink VARCHAR(255) NULL,
  spend DECIMAL(12,2) DEFAULT 0,
  impressions INT DEFAULT 0,
  reach INT DEFAULT 0,
  post_engagement INT DEFAULT 0,
  reactions INT DEFAULT 0,
  comments INT DEFAULT 0,
  saves INT DEFAULT 0,
  shares INT DEFAULT 0,
  video_views INT DEFAULT 0,
  thruplay INT DEFAULT 0,
  link_clicks INT DEFAULT 0,
  profile_visits INT DEFAULT 0,
  conversations INT DEFAULT 0,
  KEY k_acc_date (account_id, date)
) DEFAULT CHARSET=utf8mb4;

-- Meta Ads, alcance único por mês (não pode ser somado dia a dia)
CREATE TABLE IF NOT EXISTS fb_monthly_account (
  account_id VARCHAR(40) NOT NULL, month CHAR(7) NOT NULL,
  reach INT DEFAULT 0, frequency DECIMAL(8,4) DEFAULT 0,
  PRIMARY KEY (account_id, month)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS fb_monthly_campaign (
  account_id VARCHAR(40) NOT NULL, month CHAR(7) NOT NULL, campaign_id VARCHAR(40) NOT NULL,
  reach INT DEFAULT 0,
  PRIMARY KEY (account_id, month, campaign_id)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS fb_monthly_ad (
  account_id VARCHAR(40) NOT NULL, month CHAR(7) NOT NULL, campaign_id VARCHAR(40) NOT NULL, ad_name VARCHAR(255) NOT NULL,
  reach INT DEFAULT 0,
  KEY k_acc_month (account_id, month)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS fb_monthly_age_gender (
  account_id VARCHAR(40) NOT NULL, month CHAR(7) NOT NULL, age VARCHAR(16) NOT NULL, gender VARCHAR(16) NOT NULL,
  spend DECIMAL(12,2) DEFAULT 0, reach INT DEFAULT 0, impressions INT DEFAULT 0, post_engagement INT DEFAULT 0,
  KEY k_acc_month (account_id, month)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS fb_monthly_placement (
  account_id VARCHAR(40) NOT NULL, month CHAR(7) NOT NULL, platform VARCHAR(40) NOT NULL, position VARCHAR(80) NOT NULL,
  spend DECIMAL(12,2) DEFAULT 0, reach INT DEFAULT 0, impressions INT DEFAULT 0, post_engagement INT DEFAULT 0,
  KEY k_acc_month (account_id, month)
) DEFAULT CHARSET=utf8mb4;

-- Instagram, um registro por mês (alcance e contas engajadas são únicos no período)
CREATE TABLE IF NOT EXISTS ig_monthly (
  ig_account_id VARCHAR(40) NOT NULL, month CHAR(7) NOT NULL,
  reach INT DEFAULT 0, views INT DEFAULT 0, interactions INT DEFAULT 0, likes INT DEFAULT 0, comments INT DEFAULT 0,
  shares INT DEFAULT 0, saves INT DEFAULT 0, engaged INT DEFAULT 0, follows INT DEFAULT 0, unfollows INT DEFAULT 0,
  PRIMARY KEY (ig_account_id, month)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ig_media (
  ig_account_id VARCHAR(40) NOT NULL, media_id VARCHAR(40) NOT NULL,
  published_at DATETIME NOT NULL, product_type VARCHAR(20) NULL, media_type VARCHAR(30) NULL,
  caption TEXT NULL, permalink VARCHAR(255) NULL,
  reach INT DEFAULT 0, views INT DEFAULT 0, likes INT DEFAULT 0, comments INT DEFAULT 0,
  saves INT DEFAULT 0, shares INT DEFAULT 0, interactions INT DEFAULT 0,
  PRIMARY KEY (ig_account_id, media_id)
) DEFAULT CHARSET=utf8mb4;

-- Demografia dos seguidores (foto do dia da extração)
CREATE TABLE IF NOT EXISTS ig_followers_age_gender (
  ig_account_id VARCHAR(40) NOT NULL, age VARCHAR(16) NOT NULL, gender VARCHAR(4) NOT NULL, followers INT DEFAULT 0
) DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS ig_followers_country (
  ig_account_id VARCHAR(40) NOT NULL, country VARCHAR(80) NOT NULL, followers INT DEFAULT 0
) DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS ig_followers_city (
  ig_account_id VARCHAR(40) NOT NULL, city VARCHAR(120) NOT NULL, followers INT DEFAULT 0
) DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS ig_profile (
  ig_account_id VARCHAR(40) NOT NULL PRIMARY KEY, followers_count INT DEFAULT 0, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARSET=utf8mb4;

-- Configurações do app (senha do admin criada no primeiro acesso)
CREATE TABLE IF NOT EXISTS settings (
  k VARCHAR(60) NOT NULL PRIMARY KEY, v TEXT NULL
) DEFAULT CHARSET=utf8mb4;

-- Listas de contas conectadas no Stract (lidas da API uma vez por dia), usadas no cadastro
CREATE TABLE IF NOT EXISTS stract_ig_accounts (
  ig_account_id VARCHAR(40) NOT NULL PRIMARY KEY, username VARCHAR(80) NOT NULL, owner VARCHAR(255) NULL
) DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS stract_fb_accounts (
  account_id VARCHAR(40) NOT NULL PRIMARY KEY, name VARCHAR(160) NOT NULL, owner VARCHAR(255) NULL
) DEFAULT CHARSET=utf8mb4;

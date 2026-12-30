-- Painel de social media: período móvel, horários dos seguidores e público alcançado
CREATE TABLE IF NOT EXISTS ig_period (
  ig_account_id VARCHAR(40) NOT NULL, kind VARCHAR(10) NOT NULL, since DATE NOT NULL, until DATE NOT NULL,
  reach INT DEFAULT 0, views INT DEFAULT 0, interactions INT DEFAULT 0, likes INT DEFAULT 0, comments INT DEFAULT 0,
  shares INT DEFAULT 0, saves INT DEFAULT 0, engaged INT DEFAULT 0, follows INT DEFAULT 0, unfollows INT DEFAULT 0, profile_views INT DEFAULT 0, taps INT DEFAULT 0, taps_json TEXT NULL,
  PRIMARY KEY (ig_account_id, kind)
) DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS ig_online (
  ig_account_id VARCHAR(40) NOT NULL, date DATE NOT NULL, hour TINYINT NOT NULL, followers INT DEFAULT 0,
  PRIMARY KEY (ig_account_id, date, hour)
) DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS ig_audience (
  ig_account_id VARCHAR(40) NOT NULL, kind VARCHAR(10) NOT NULL, dim VARCHAR(12) NOT NULL, k1 VARCHAR(120) NOT NULL, k2 VARCHAR(8) NOT NULL DEFAULT '', value INT DEFAULT 0
) DEFAULT CHARSET=utf8mb4;

-- OrangeLoja — esquema SQLite (modo demonstração/testes)
-- Uso: php demo/seed.php   (cria o banco demo/demo.sqlite com dados de exemplo)

CREATE TABLE IF NOT EXISTS `loja_admins` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `email` TEXT NOT NULL UNIQUE,
  `password_hash` TEXT NOT NULL,
  `created_at` TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `loja_resellers` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `email` TEXT NOT NULL UNIQUE,
  `password_hash` TEXT NOT NULL,
  `phone` TEXT DEFAULT '',
  `balance` REAL NOT NULL DEFAULT 0,
  `status` TEXT NOT NULL DEFAULT 'pending',
  `notes` TEXT NULL,
  `created_at` TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `loja_products` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `description` TEXT NULL,
  `type` TEXT NOT NULL DEFAULT 'line',
  `price` REAL NOT NULL DEFAULT 0,
  `panel_credits` INTEGER NOT NULL DEFAULT 0,
  `duration_months` INTEGER NOT NULL DEFAULT 1,
  `max_connections` INTEGER NOT NULL DEFAULT 1,
  `bouquet_ids` TEXT DEFAULT NULL,
  `server_id` INTEGER DEFAULT NULL,
  `trial_days` INTEGER NOT NULL DEFAULT 0,
  `extra_payload` TEXT NULL,
  `active` INTEGER NOT NULL DEFAULT 1,
  `sort` INTEGER NOT NULL DEFAULT 100,
  `created_at` TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `loja_orders` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `reseller_id` INTEGER NOT NULL,
  `product_id` INTEGER NOT NULL,
  `status` TEXT NOT NULL DEFAULT 'pending_payment',
  `amount` REAL NOT NULL DEFAULT 0,
  `username` TEXT DEFAULT NULL,
  `password` TEXT DEFAULT NULL,
  `panel_line_id` INTEGER DEFAULT NULL,
  `panel_result` TEXT NULL,
  `error_message` TEXT DEFAULT NULL,
  `created_at` TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fulfilled_at` TEXT NULL
);

CREATE TABLE IF NOT EXISTS `loja_wallet_tx` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `reseller_id` INTEGER NOT NULL,
  `amount` REAL NOT NULL,
  `type` TEXT NOT NULL,
  `description` TEXT NOT NULL DEFAULT '',
  `admin_id` INTEGER NULL,
  `created_at` TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `loja_settings` (
  `k` TEXT PRIMARY KEY,
  `v` TEXT NULL
);

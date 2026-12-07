-- OrangeLoja — Loja de Revenda secundária do OrangeXCVM
-- Esquema MySQL/MariaDB. Rode: mysql -u USER -p NOME_DO_BANCO < schema.sql

CREATE TABLE IF NOT EXISTS `loja_admins` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `loja_resellers` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(40) DEFAULT '',
  `balance` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('pending','active','blocked') NOT NULL DEFAULT 'pending',
  `notes` TEXT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `loja_products` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `type` ENUM('line','trial_line','mag','enigma') NOT NULL DEFAULT 'line',
  `price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `panel_credits` INT NOT NULL DEFAULT 0,
  `duration_months` INT NOT NULL DEFAULT 1,
  `max_connections` INT NOT NULL DEFAULT 1,
  `bouquet_ids` VARCHAR(255) DEFAULT NULL,   -- lista de IDs de agrupamentos, ex.: "1,2,3"
  `server_id` INT UNSIGNED DEFAULT NULL,     -- servidor preferido no painel
  `trial_days` INT NOT NULL DEFAULT 0,       -- só para trial_line
  `extra_payload` TEXT NULL,                 -- JSON mesclado no request do painel
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort` INT NOT NULL DEFAULT 100,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `loja_orders` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `reseller_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `status` ENUM('pending_payment','paid','fulfilled','failed','cancelled') NOT NULL DEFAULT 'pending_payment',
  `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `username` VARCHAR(120) DEFAULT NULL,
  `password` VARCHAR(120) DEFAULT NULL,
  `panel_line_id` INT UNSIGNED DEFAULT NULL,
  `panel_result` TEXT NULL,
  `error_message` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fulfilled_at` DATETIME NULL,
  INDEX (`reseller_id`), INDEX (`status`),
  CONSTRAINT `fk_loja_order_reseller` FOREIGN KEY (`reseller_id`) REFERENCES `loja_resellers`(`id`),
  CONSTRAINT `fk_loja_order_product` FOREIGN KEY (`product_id`) REFERENCES `loja_products`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `loja_wallet_tx` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `reseller_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,           -- positivo = crédito, negativo = débito
  `type` ENUM('credit','debit','purchase') NOT NULL,
  `description` VARCHAR(255) NOT NULL DEFAULT '',
  `admin_id` INT UNSIGNED NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (`reseller_id`),
  CONSTRAINT `fk_loja_tx_reseller` FOREIGN KEY (`reseller_id`) REFERENCES `loja_resellers`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `loja_settings` (
  `k` VARCHAR(80) PRIMARY KEY,
  `v` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Valores iniciais de configuração (edite depois na área admin da loja)
INSERT INTO `loja_settings` (`k`, `v`) VALUES
  ('panel_url', ''),
  ('panel_api_key', ''),
  ('pix_key', ''),
  ('pix_name', ''),
  ('store_name', 'OrangeLoja'),
  ('auto_fulfill', '1'),
  ('require_approval', '0')
ON DUPLICATE KEY UPDATE `k` = VALUES(`k`);

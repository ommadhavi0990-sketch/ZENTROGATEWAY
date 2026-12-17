-- FAMAPI cPanel MySQL Database Schema (SaaS Version)

CREATE TABLE IF NOT EXISTS users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'user', -- 'user' or 'admin'
    telegram_id VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS api_users (
    id         BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id    BIGINT,
    api_key    VARCHAR(255) UNIQUE NOT NULL,
    gmail_user VARCHAR(255) NULL,
    gmail_pass VARCHAR(255) NULL,
    fampay_upi VARCHAR(255) NULL,
    status     VARCHAR(50) DEFAULT 'active', -- 'active' or 'suspended'
    expires_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS used_utrs (
    id       BIGINT AUTO_INCREMENT PRIMARY KEY,
    api_key  VARCHAR(255) NOT NULL,
    utr      VARCHAR(255) NOT NULL,
    amount   DECIMAL(10, 2),
    used_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(api_key, utr)
);

CREATE TABLE IF NOT EXISTS deleted_keys (
    id         BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id    BIGINT,
    api_key    VARCHAR(255) NOT NULL,
    gmail_user VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL,
    deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT, -- Linked to the user who created it
    order_id VARCHAR(255) UNIQUE NOT NULL,
    upi_id VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    utr VARCHAR(255),
    transaction_id VARCHAR(255),
    sender_name VARCHAR(255),
    payment_time VARCHAR(255),
    verification_source VARCHAR(64),
    verification_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS admin_settings (
    id INT PRIMARY KEY DEFAULT 1,
    master_api_key VARCHAR(255),
    master_upi_id VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quota INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS plan_purchases (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    plan_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    order_id VARCHAR(255) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS payment_links (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    slug VARCHAR(160) UNIQUE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    merchant_upi VARCHAR(160) NULL,
    status VARCHAR(32) DEFAULT 'active',
    expires_at TIMESTAMP NULL,
    redirect_url VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS merchant_connections (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    merchant_name VARCHAR(160) NOT NULL,
    provider VARCHAR(32) NOT NULL,
    upi_id VARCHAR(160) NOT NULL,
    registered_mobile VARCHAR(32) NOT NULL,
    sender_filter VARCHAR(255) NOT NULL,
    webhook_url VARCHAR(255) NOT NULL,
    webhook_secret_hash VARCHAR(128) NOT NULL,
    status VARCHAR(24) NOT NULL DEFAULT 'active',
    is_primary TINYINT(1) NOT NULL DEFAULT 0,
    last_webhook_at DATETIME NULL,
    last_webhook_status VARCHAR(32) NULL,
    last_webhook_sender VARCHAR(255) NULL,
    last_webhook_preview TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY user_provider_upi (user_id, provider, upi_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

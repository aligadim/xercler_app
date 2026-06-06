-- =========================================================
--  XƏRCLƏRİN İDARƏSİ - verilənlər bazası
--  MySQL / phpMyAdmin-də işə salın
-- =========================================================

CREATE DATABASE IF NOT EXISTS xercler
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE xercler;

-- 1) Ödəniş kateqoriyaları
CREATE TABLE categories (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2) Valyutalar
CREATE TABLE currencies (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3) Müştərilər
CREATE TABLE customers (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  name  VARCHAR(150) NOT NULL,
  phone VARCHAR(50) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4) Ödənişlər
CREATE TABLE payments (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  amount       DECIMAL(15,2) NOT NULL,
  category_id  INT NOT NULL,
  currency_id  INT NOT NULL,
  type         ENUM('medaxil','mexaric') NOT NULL,  -- növü: mədaxil / məxaric
  customer_id  INT NOT NULL,
  review       TEXT NULL,                            -- rəy (boş ola bilər)
  payment_date DATE NOT NULL,
  CONSTRAINT fk_pay_cat  FOREIGN KEY (category_id) REFERENCES categories(id),
  CONSTRAINT fk_pay_cur  FOREIGN KEY (currency_id) REFERENCES currencies(id),
  CONSTRAINT fk_pay_cust FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

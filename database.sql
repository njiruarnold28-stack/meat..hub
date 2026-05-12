-- ═══════════════════════════════════════════════════════════════
-- Meat Hub Kenya — Optimized Production Database Schema
-- Includes: indexes, proper column types, constraints
-- ═══════════════════════════════════════════════════════════════

SET FOREIGN_KEY_CHECKS = 0;
SET sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO';

CREATE DATABASE IF NOT EXISTS meat_hub_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE meat_hub_db;

-- ── USERS ────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id         INT UNSIGNED     AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100)     NOT NULL,
    email      VARCHAR(100)     NOT NULL,
    phone      VARCHAR(20)      NOT NULL,
    password   VARCHAR(255)     NOT NULL,
    role       ENUM('customer','vendor','butcher','admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_users_email (email),
    INDEX idx_users_phone (phone),
    INDEX idx_users_role  (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── PRODUCTS ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
    id          INT UNSIGNED     AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)     NOT NULL,
    price       DECIMAL(10,2)    NOT NULL,
    unit        VARCHAR(20)      NOT NULL,
    image_url   VARCHAR(255)     DEFAULT NULL,
    stock       SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    description TEXT             DEFAULT NULL,
    category    VARCHAR(50)      NOT NULL DEFAULT 'Other',
    created_at  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_products_category (category),
    INDEX idx_products_stock    (stock),
    FULLTEXT INDEX ft_products_search (name, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── ORDERS ────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
    id            INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED  NOT NULL,
    total_amount  DECIMAL(10,2) NOT NULL,
    status        ENUM('pending','confirmed','processing','delivered','cancelled') NOT NULL DEFAULT 'pending',
    scheduled_for DATETIME      NOT NULL,
    order_type    ENUM('meat','live_animal') NOT NULL DEFAULT 'meat',
    notes         TEXT          DEFAULT NULL,
    created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_orders_user_id   (user_id),
    INDEX idx_orders_status    (status),
    INDEX idx_orders_scheduled (scheduled_for)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── ORDER ITEMS ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS order_items (
    id         INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    order_id   INT UNSIGNED  NOT NULL,
    product_id INT UNSIGNED  DEFAULT NULL,
    quantity   SMALLINT UNSIGNED NOT NULL,
    price      DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    INDEX idx_order_items_order_id   (order_id),
    INDEX idx_order_items_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── BUTCHER BOOKINGS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS butcher_bookings (
    id             INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    user_id        INT UNSIGNED  NOT NULL,
    animal_type    ENUM('Cow','Goat','Camel') NOT NULL,
    quantity       TINYINT UNSIGNED NOT NULL DEFAULT 1,
    location       VARCHAR(255)  NOT NULL,
    scheduled_date DATE          NOT NULL,
    scheduled_time TIME          NOT NULL,
    total_quote    DECIMAL(10,2) NOT NULL,
    deposit_paid   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status         ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
    created_at     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_bookings_user_id  (user_id),
    INDEX idx_bookings_date     (scheduled_date),
    INDEX idx_bookings_status   (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ═══════════════════════════════════════════════════════════════
-- SEED DATA — Product Inventory
-- ═══════════════════════════════════════════════════════════════

TRUNCATE TABLE order_items;
TRUNCATE TABLE orders;
TRUNCATE TABLE butcher_bookings;
TRUNCATE TABLE products;

INSERT INTO products (name, price, unit, image_url, stock, description, category) VALUES
-- BEEF
('Beef Standard',         780.00, 'kg',    'beef_standard',   100, 'Local butchery quality cut',         'Beef'),
('Beef Sirloin Steak',    850.00, 'kg',    'beef_sirloin',     45, 'Premium cut, well-marbled',          'Beef'),
('Beef Ribs',             950.00, 'kg',    'beef_ribs',        30, 'Ideal for slow cooking',             'Beef'),
('Beef T-Bone',          1300.00, 'kg',    'beef_tbone',       15, 'Extra thick prime T-Bone',           'Beef'),
('Beef Fillet',          1550.00, 'kg',    'beef_fillet',      10, 'Super tender center-cut',            'Beef'),
('Beef Matumbo',          450.00, 'kg',    'beef_matumbo',     50, 'Cleaned and ready to cook',          'Beef'),
('Beef Liver',            600.00, 'kg',    'beef_liver',       20, 'Fresh, nutrient-rich liver',         'Beef'),
-- GOAT
('Goat Standard',         750.00, 'kg',    'goat_standard',    35, 'Fresh local goat',                   'Goat'),
('Goat Premium Cuts',    1000.00, 'kg',    'goat_premium',     20, 'Chops and leg cuts',                 'Goat'),
-- MUTTON
('Mutton Standard',       800.00, 'kg',    'mutton_standard',  25, 'Tender mutton',                      'Mutton'),
('Lamb Chops',           1200.00, 'kg',    'lamb_chops',       15, 'Premium lamb rack',                  'Mutton'),
-- CAMEL
('Camel Meat Wholesale',  320.00, 'kg',    'camel_wholesale',  50, 'Bulk price — wholesale only',        'Camel'),
('Camel Premium Cuts',    750.00, 'kg',    'camel_premium',    25, 'Tender camel fillet',                'Camel'),
-- CHICKEN
('Whole Chicken',         550.00, 'whole', 'chicken_whole',    60, 'Fresh kienyeji chicken',             'Chicken'),
('Chicken Breast Fillet', 800.00, 'kg',    'chicken_breast',   40, 'Boneless breast',                   'Chicken'),
('Chicken Wings',         750.00, 'kg',    'chicken_wings',    30, 'Party pack spicy wings',             'Chicken'),
('Chicken Gizzards',      500.00, 'kg',    'chicken_gizzards', 25, 'Traditional favorite',              'Chicken'),
-- PORK
('Pork Spare Ribs',       780.00, 'kg',    'pork_ribs',        25, 'Farm fresh',                        'Pork'),
('Pork Chops',            850.00, 'kg',    'pork_chops',       20, 'Juicy center-cut pork chops',        'Pork'),
('Bacon',                1100.00, 'kg',    'bacon',            30, 'Crispy premium bacon',               'Pork'),
-- SPECIALS
('Nyama Choma Mix',      1200.00, '2kg',   'nyama_choma',      40, 'Ready-to-grill mixed selection',     'Specials'),
('Beef Burger Patties',   950.00, 'kg',    'burger_patties',   40, '100% beef patties, 4-pack',         'Specials'),
('Beef Sausages',         650.00, 'kg',    'beef_sausages',    50, 'Gourmet beef sausage links',         'Specials');

SET FOREIGN_KEY_CHECKS = 1;

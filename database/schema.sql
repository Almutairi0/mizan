-- Mizan: Personal Budget & Expense Tracker
-- SENG 362 Group Project, Option 2 (Banking)
-- Import this file in phpMyAdmin (Import tab) or run:
--   mysql -u root -p < database/schema.sql

DROP DATABASE IF EXISTS budget_tracker;
CREATE DATABASE budget_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE budget_tracker;

-- ---------------------------------------------------------------
-- Users: one row per account. Passwords are stored as bcrypt hashes.
-- ---------------------------------------------------------------
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100)  NOT NULL,
    email         VARCHAR(190)  NOT NULL UNIQUE,
    password_hash VARCHAR(255)  NOT NULL,
    created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Categories: each user owns their own income/expense categories.
-- monthly_limit is an optional budget for expense categories.
-- ---------------------------------------------------------------
CREATE TABLE categories (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED  NOT NULL,
    name          VARCHAR(60)   NOT NULL,
    type          ENUM('income','expense') NOT NULL,
    monthly_limit DECIMAL(12,2) NULL,
    created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_category (user_id, name, type),
    CONSTRAINT fk_categories_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Transactions: the main resource (full CRUD).
-- Income or expense is taken from the category, so it can never
-- disagree with it.
-- ---------------------------------------------------------------
CREATE TABLE transactions (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED  NOT NULL,
    category_id INT UNSIGNED  NOT NULL,
    amount      DECIMAL(12,2) NOT NULL,
    description VARCHAR(255)  NOT NULL DEFAULT '',
    txn_date    DATE          NOT NULL,
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_date (user_id, txn_date),
    CONSTRAINT chk_amount_positive CHECK (amount > 0),
    CONSTRAINT fk_transactions_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_transactions_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Demo data
-- Login: demo@mizan.test  /  Demo@1234
-- ---------------------------------------------------------------
INSERT INTO users (id, name, email, password_hash) VALUES
(1, 'Demo User', 'demo@mizan.test', '$2y$10$OBBmurA5BTC31ecsdm528.fATK1Tmc9cy.azxuT.RelMG5Hcp9ElG');

INSERT INTO categories (id, user_id, name, type, monthly_limit) VALUES
(1, 1, 'Salary',           'income',  NULL),
(2, 1, 'Freelance',        'income',  NULL),
(3, 1, 'Food & Groceries', 'expense', 1500.00),
(4, 1, 'Transport',        'expense', 600.00),
(5, 1, 'Rent',             'expense', 3000.00),
(6, 1, 'Utilities',        'expense', 400.00),
(7, 1, 'Entertainment',    'expense', 300.00);

-- Dates are relative to today so the dashboard always has data for the current month.
INSERT INTO transactions (user_id, category_id, amount, description, txn_date) VALUES
(1, 1, 9000.00, 'Monthly salary',            DATE_FORMAT(CURDATE(), '%Y-%m-01')),
(1, 5, 3000.00, 'Apartment rent',            DATE_FORMAT(CURDATE(), '%Y-%m-01')),
(1, 3,  245.50, 'Weekly groceries',          DATE_FORMAT(CURDATE(), '%Y-%m-01')),
(1, 4,  120.00, 'Fuel',                      DATE_FORMAT(CURDATE(), '%Y-%m-01')),
(1, 6,  310.75, 'Electricity and internet',  DATE_FORMAT(CURDATE(), '%Y-%m-01')),
(1, 7,   85.00, 'Cinema tickets',            DATE_FORMAT(CURDATE(), '%Y-%m-01')),
(1, 2, 1200.00, 'Website project payment',   DATE_FORMAT(CURDATE(), '%Y-%m-01')),
(1, 3,  410.20, 'Groceries and household',   DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-10')),
(1, 1, 9000.00, 'Monthly salary',            DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')),
(1, 5, 3000.00, 'Apartment rent',            DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')),
(1, 4,  260.00, 'Fuel and car wash',         DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-15'));

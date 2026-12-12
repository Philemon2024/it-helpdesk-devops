-- ==========================================
-- IT HELPDESK MANAGEMENT SYSTEM
-- Database schema
-- ==========================================

CREATE DATABASE IF NOT EXISTS it_helpdesk_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE it_helpdesk_db;

-- ==========================================
-- 1. USERS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,

    role ENUM(
        'admin',
        'technician',
        'employee'
    ) NOT NULL DEFAULT 'employee',

    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- 2. CATEGORIES TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- 3. TICKETS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,
    technician_id INT DEFAULT NULL,
    category_id INT NOT NULL,

    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,

    priority ENUM(
        'low',
        'medium',
        'high',
        'urgent'
    ) NOT NULL DEFAULT 'medium',

    status ENUM(
        'open',
        'in_progress',
        'resolved',
        'closed'
    ) NOT NULL DEFAULT 'open',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_ticket_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_ticket_technician
        FOREIGN KEY (technician_id)
        REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_ticket_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT,

    INDEX idx_ticket_status (status),
    INDEX idx_ticket_priority (priority),
    INDEX idx_ticket_user (user_id),
    INDEX idx_ticket_technician (technician_id)
) ENGINE=InnoDB;

-- ==========================================
-- 4. TICKET COMMENTS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS ticket_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,

    ticket_id INT NOT NULL,
    user_id INT NOT NULL,

    comment TEXT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_comment_ticket
        FOREIGN KEY (ticket_id)
        REFERENCES tickets(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_comment_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE RESTRICT,

    INDEX idx_comment_ticket (ticket_id)
) ENGINE=InnoDB;

-- ==========================================
-- 5. INSERT DEFAULT CATEGORIES
-- ==========================================

INSERT IGNORE INTO categories
(category_name, description)
VALUES
('Hardware', 'Computer and hardware problems'),
('Software', 'Software installation and errors'),
('Network', 'Internet and network connectivity'),
('Printer', 'Printer and printing problems'),
('Account Access', 'Login and account access issues'),
('Other', 'Other technical support requests');

-- ==========================================
-- DATABASE CREATION COMPLETED
-- ==========================================
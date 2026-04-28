-- ============================================================
-- Library Management System - Database Schema
-- Import this file in phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

-- -----------------------------------------------
-- Table: books
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS books (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    isbn            VARCHAR(20) UNIQUE NOT NULL,
    title           VARCHAR(200) NOT NULL,
    author          VARCHAR(150) NOT NULL,
    category        VARCHAR(100) NOT NULL,
    publisher       VARCHAR(150),
    total_copies    INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,
    added_on        DATE NOT NULL
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table: members
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS members (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    member_id   VARCHAR(20) UNIQUE NOT NULL,
    name        VARCHAR(150) NOT NULL,
    email       VARCHAR(150),
    phone       VARCHAR(15),
    address     TEXT,
    joined_on   DATE NOT NULL,
    status      ENUM('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table: issue_records
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS issue_records (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    book_id     INT NOT NULL,
    member_id   INT NOT NULL,
    issue_date  DATE NOT NULL,
    due_date    DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status      ENUM('issued','returned') NOT NULL DEFAULT 'issued',
    FOREIGN KEY (book_id)   REFERENCES books(id)   ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table: fines
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS fines (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    issue_id     INT NOT NULL,
    days_overdue INT NOT NULL DEFAULT 0,
    fine_amount  DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    paid         TINYINT(1) NOT NULL DEFAULT 0,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (issue_id) REFERENCES issue_records(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Sample Data: Books
-- -----------------------------------------------
INSERT INTO books (isbn, title, author, category, publisher, total_copies, available_copies, added_on) VALUES
('978-0-06-112008-4', 'To Kill a Mockingbird', 'Harper Lee', 'Fiction', 'J. B. Lippincott', 3, 3, CURDATE()),
('978-0-7432-7356-5', '1984', 'George Orwell', 'Dystopian', 'Secker & Warburg', 2, 2, CURDATE()),
('978-0-7432-7357-2', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', 'Scribner', 4, 4, CURDATE()),
('978-0-7432-7358-9', 'The Alchemist', 'Paulo Coelho', 'Fiction', 'HarperOne', 5, 5, CURDATE()),
('978-0-7432-7359-6', 'Atomic Habits', 'James Clear', 'Self-Help', 'Avery', 3, 3, CURDATE()),
('978-0-7432-7360-2', 'Clean Code', 'Robert C. Martin', 'Technology', 'Prentice Hall', 2, 2, CURDATE()),
('978-0-7432-7361-9', 'Introduction to Algorithms', 'CLRS', 'Technology', 'MIT Press', 2, 2, CURDATE()),
('978-0-7432-7362-6', 'Sapiens', 'Yuval Noah Harari', 'History', 'Harper', 3, 3, CURDATE());

-- -----------------------------------------------
-- Sample Data: Members
-- -----------------------------------------------
INSERT INTO members (member_id, name, email, phone, address, joined_on, status) VALUES
('LIB001', 'Arjun Sharma', 'arjun@email.com', '9876543210', 'Mumbai, Maharashtra', CURDATE(), 'active'),
('LIB002', 'Priya Patel', 'priya@email.com', '9876543211', 'Pune, Maharashtra', CURDATE(), 'active'),
('LIB003', 'Rahul Verma', 'rahul@email.com', '9876543212', 'Delhi, India', CURDATE(), 'active'),
('LIB004', 'Sneha Joshi', 'sneha@email.com', '9876543213', 'Bangalore, Karnataka', CURDATE(), 'active');

CREATE DATABASE IF NOT EXISTS interior_design;
USE interior_design;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    full_name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS quotations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    property_type VARCHAR(100) NOT NULL,
    bhk VARCHAR(50) NOT NULL,
    carpet_area INT NOT NULL,
    budget_type VARCHAR(50) NOT NULL,
    total_cost DECIMAL(15, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Default users
INSERT IGNORE INTO users (username, password, role, full_name) VALUES 
('admin', 'password123', 'admin', 'System Administrator'),
('user', 'user123', 'user', 'Demo Customer');

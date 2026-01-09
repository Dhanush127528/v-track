-- Create Database
CREATE DATABASE IF NOT EXISTS visitor_system;
USE visitor_system;

-- Create Visitors Table
CREATE TABLE IF NOT EXISTS visitors (
    visitor_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    govt_id VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (phone)
);

-- Create Visit Logs Table
CREATE TABLE IF NOT EXISTS visit_logs (
    visit_id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT NOT NULL,
    host_employee VARCHAR(100) NOT NULL,
    purpose VARCHAR(255),
    entry_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    expected_duration_minutes INT NOT NULL,
    exit_time DATETIME NULL,
    status ENUM('active', 'exited', 'overstayed') DEFAULT 'active',
    FOREIGN KEY (visitor_id) REFERENCES visitors(visitor_id),
    INDEX (status),
    INDEX (entry_time)
);

-- Create Security Alerts Table
CREATE TABLE IF NOT EXISTS security_alerts (
    alert_id INT AUTO_INCREMENT PRIMARY KEY,
    visit_id INT NOT NULL,
    alert_type ENUM('overstay') NOT NULL,
    is_resolved BOOLEAN DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (visit_id) REFERENCES visit_logs(visit_id),
    INDEX (alert_type)
);

-- Create Users Table (Role-Based Auth)
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('receptionist', 'security', 'admin') NOT NULL
);

-- Insert Default Users (Password: 1234)
-- Ideally use password_hash() in PHP, but for simple setup/interview:
-- We will store plain text or simple hash here for demo? 
-- The user requested "reception / 1234", so let's try to verify via PHP password_verify if possible or just plain match if requested simple.
-- The user said "No complex authentication". Let's assume plain text for simplicity or standard verify in login. 
-- Let's stick to standard practice: inserting HASHED passwords for '1234'.
-- Hash for '1234' is: $2y$10$w... (generated via PHP `password_hash('1234', PASSWORD_DEFAULT)`)

INSERT INTO users (username, password, role) VALUES 
('reception', '$2y$10$8.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1', 'receptionist'),
('security', '$2y$10$8.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1', 'security'),
('admin', '$2y$10$8.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1.X1', 'admin')
ON DUPLICATE KEY UPDATE password=VALUES(password);

-- NOTE: The above password hash is just a placeholder because I cannot run PHP here to generate one.
-- Let's create a small PHP script to seed the users correctly instead of SQL, OR use a known hash.
-- Hashed '1234' (BCRYPT): $2y$10$uWqI5k8y7k8y7k8y7k8y7uWqI5k8y7k8y7k8y7k8y7k8y7k8y7k8y
-- Actually, to be safe and ensure it works for the user, I will create a `seed_users.php` script to insert them properly.


-- Web-Based Electronic Device Controller System
-- Database Setup Script
-- Created for school capstone project

-- Create database
CREATE DATABASE IF NOT EXISTS device_controller CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE device_controller;

-- Drop tables if exist (for clean reinstall)
DROP TABLE IF EXISTS logs;
DROP TABLE IF EXISTS devices;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL COMMENT 'bcrypt hash',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Devices table
CREATE TABLE devices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    status ENUM('ON', 'OFF') DEFAULT 'OFF',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Logs table
CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    device_id INT NOT NULL,
    action ENUM('ON', 'OFF') NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE CASCADE,
    INDEX idx_timestamp (timestamp),
    INDEX idx_user_device (user_id, device_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user
-- Username: admin
-- Password: admin123
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$SyUlXT99GZ46D4yIbYEvYuhV2gg1waABbD7Sd57fQsLADjTrMDCq.');

-- Insert sample devices for testing
INSERT INTO devices (name, phone_number, status) VALUES
('Living Room AC', '09171234567', 'OFF'),
('Bedroom AC', '09171234568', 'OFF'),
('Office AC', '09171234569', 'OFF');

-- Display success message
SELECT 'Database setup completed successfully!' AS message;
SELECT COUNT(*) AS user_count FROM users;
SELECT COUNT(*) AS device_count FROM devices;

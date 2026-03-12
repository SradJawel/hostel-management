-- Hostel Management System Database
-- Run this in phpMyAdmin

CREATE DATABASE IF NOT EXISTS hostel_db;
USE hostel_db;

-- Settings table
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY DEFAULT 1,
    hostel_name VARCHAR(255) DEFAULT 'My Hostel',
    hostel_address VARCHAR(500) DEFAULT 'Enter your address',
    hostel_phone VARCHAR(50) DEFAULT '08012345678',
    hostel_email VARCHAR(255) DEFAULT 'info@hostel.com',
    monthly_rate DECIMAL(10,2) DEFAULT 150000.00,
    weekly_rate DECIMAL(10,2) DEFAULT 37500.00,
    admin_password VARCHAR(255) DEFAULT 'admin123',
    paystack_public_key VARCHAR(255) DEFAULT '',
    paystack_secret_key VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default settings
INSERT INTO settings (id, hostel_name) VALUES (1, 'My Hostel') 
ON DUPLICATE KEY UPDATE id=1;

-- Rooms table
CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number INT NOT NULL UNIQUE,
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert 8 rooms
INSERT INTO rooms (room_number, is_available) VALUES 
(1, 1), (2, 1), (3, 1), (4, 1), (5, 1), (6, 1), (7, 1), (8, 1)
ON DUPLICATE KEY UPDATE room_number=room_number;

-- Tenants table
CREATE TABLE IF NOT EXISTS tenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(50) NOT NULL,
    emergency_contact VARCHAR(50),
    school_department VARCHAR(255),
    room_ids VARCHAR(50) NOT NULL,
    payment_plan ENUM('monthly', 'weekly') DEFAULT 'monthly',
    is_muslim TINYINT(1) DEFAULT 0,
    prayer_frequency ENUM('five_daily', 'sometimes', 'rarely', 'never') DEFAULT 'five_daily',
    quran_reading ENUM('daily', 'weekly', 'occasionally', 'never') DEFAULT 'daily',
    mosque_attendance ENUM('always', 'fridays_only', 'sometimes', 'never') DEFAULT 'always',
    additional_info TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_type ENUM('monthly', 'weekly') DEFAULT 'monthly',
    status ENUM('pending', 'paid', 'overdue') DEFAULT 'pending',
    due_date DATE NOT NULL,
    paid_date DATE NULL,
    payment_reference VARCHAR(255),
    payment_method ENUM('cash', 'paystack', 'transfer') DEFAULT 'cash',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

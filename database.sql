-- Scholarship Portal Database Schema
-- Created: January 2026
-- Description: Complete database structure for the Scholarship Portal application

-- Create Database
CREATE DATABASE IF NOT EXISTS scholarship_portal;
USE scholarship_portal;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    cnic VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Education Table
CREATE TABLE IF NOT EXISTS education (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    degree VARCHAR(100) NOT NULL,
    gpa DECIMAL(3, 2) NOT NULL,
    percentile DECIMAL(5, 2) GENERATED ALWAYS AS (gpa * 25) STORED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_gpa (gpa),
    INDEX idx_percentile (percentile)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Scholarships Table
CREATE TABLE IF NOT EXISTS scholarships (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    institute VARCHAR(150) NOT NULL,
    country VARCHAR(100) NOT NULL,
    degree_required VARCHAR(100) NOT NULL,
    min_percentage DECIMAL(5, 2) NOT NULL,
    benefits LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_degree (degree_required),
    INDEX idx_percentage (min_percentage),
    INDEX idx_country (country)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Applications Table (for tracking scholarship applications)
CREATE TABLE IF NOT EXISTS applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    scholarship_id INT NOT NULL,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (scholarship_id) REFERENCES scholarships(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (user_id, scholarship_id),
    INDEX idx_user_id (user_id),
    INDEX idx_scholarship_id (scholarship_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Admin User (password: admin123)
INSERT IGNORE INTO users (name, email, cnic, password, role) VALUES (
    'Administrator',
    'admin@scholarship.local',
    '12345-1234567-1',
    '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tSm',
    'admin'
);

-- Sample Scholarships
INSERT IGNORE INTO scholarships (name, institute, country, degree_required, min_percentage, benefits) VALUES
(
    'Merit Excellence Scholarship',
    'Cambridge University',
    'United Kingdom',
    'Bachelor of Science',
    75.00,
    'Full tuition coverage, Monthly stipend of £500, Accommodation provided, Duration: 4 years'
),
(
    'Global Leaders Fund',
    'Oxford University',
    'United Kingdom',
    'Bachelor of Science',
    80.00,
    'Full tuition and living expenses, Research opportunities, Mentorship program, Duration: 3-4 years'
),
(
    'Engineering Excellence Award',
    'ETH Zurich',
    'Switzerland',
    'Bachelor of Engineering',
    78.00,
    'Full tuition, Monthly stipend of CHF 1200, Research facilities access, Duration: 3-4 years'
),
(
    'International Student Scholarship',
    'Harvard University',
    'United States',
    'Bachelor of Arts',
    85.00,
    'Full financial aid based on need, Campus employment opportunities, Visa sponsorship, Duration: 4 years'
),
(
    'STEM Innovation Grant',
    'MIT',
    'United States',
    'Bachelor of Science',
    82.00,
    'Tuition coverage, Monthly stipend, Lab equipment access, Internship placement, Duration: 4 years'
);

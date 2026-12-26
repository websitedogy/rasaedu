-- RASA Contact Form Database Schema
-- MySQL Database

CREATE DATABASE IF NOT EXISTS rasa_contact;
USE rasa_contact;

-- Contact submissions table
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    service_type VARCHAR(50),
    project_description TEXT,
    file_path VARCHAR(255),
    file_name VARCHAR(255),
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('new', 'contacted', 'quoted', 'completed') DEFAULT 'new',
    notes TEXT,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_submission_date (submission_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Services requested table (for checkbox services)
CREATE TABLE IF NOT EXISTS submission_services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    submission_id INT NOT NULL,
    service_name VARCHAR(100) NOT NULL,
    FOREIGN KEY (submission_id) REFERENCES contact_submissions(id) ON DELETE CASCADE,
    INDEX idx_submission (submission_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data for testing
INSERT INTO contact_submissions (name, email, phone, service_type, project_description, status) VALUES
('Test User', 'test@example.com', '+919876543210', 'PhD Support', 'Need help with data analysis', 'new');

-- Insert sample services
INSERT INTO submission_services (submission_id, service_name) VALUES
(1, 'Data Analysis (SPSS / Qualitative)'),
(1, 'Thesis / Dissertation Formatting');

-- Consultation requests table
CREATE TABLE IF NOT EXISTS consultation_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    qualification VARCHAR(50),
    subject VARCHAR(200) NOT NULL,
    urgency ENUM('normal', 'urgent', 'emergency') DEFAULT 'normal',
    message TEXT NOT NULL,
    status ENUM('new', 'contacted', 'quoted', 'completed') DEFAULT 'new',
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_submission_date (submission_date),
    INDEX idx_urgency (urgency)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

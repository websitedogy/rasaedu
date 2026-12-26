-- Create consultation_requests table for RASA Academic
-- This table matches all fields from the get_consultation.html form

CREATE TABLE IF NOT EXISTS consultation_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL COMMENT 'Full name from fullName field',
    email VARCHAR(100) NOT NULL COMMENT 'Email from email field',
    phone VARCHAR(20) DEFAULT NULL COMMENT 'Phone from phone field',
    qualification VARCHAR(100) DEFAULT NULL COMMENT 'Academic status from status field',
    subject VARCHAR(500) DEFAULT NULL COMMENT 'Subject from researchTitle field',
    urgency ENUM('normal', 'urgent', 'emergency') DEFAULT 'normal' COMMENT 'Urgency from timeline radio',
    message TEXT DEFAULT NULL COMMENT 'Message from description textarea',
    contact_method VARCHAR(50) DEFAULT NULL COMMENT 'Preferred contact method from contactMethod select',
    institution VARCHAR(200) DEFAULT NULL COMMENT 'Institution from institution field',
    services_required TEXT DEFAULT NULL COMMENT 'Selected services from checkboxes (comma separated)',
    discipline VARCHAR(100) DEFAULT NULL COMMENT 'Research field from discipline select',
    project_title VARCHAR(500) DEFAULT NULL COMMENT 'Project title from researchTitle field',
    timeline VARCHAR(100) DEFAULT NULL COMMENT 'Timeline from timeline radio',
    budget_range VARCHAR(100) DEFAULT NULL COMMENT 'Budget from budget radio',
    file_name VARCHAR(255) DEFAULT NULL COMMENT 'Uploaded file name',
    file_path VARCHAR(500) DEFAULT NULL COMMENT 'Uploaded file path',
    file_size INT DEFAULT NULL COMMENT 'Uploaded file size in bytes',
    additional_notes TEXT DEFAULT NULL COMMENT 'Additional notes from notes textarea',
    consent_given TINYINT(1) DEFAULT 0 COMMENT 'Consent from consent checkbox',
    status ENUM('new', 'contacted', 'quoted', 'completed') DEFAULT 'new' COMMENT 'Request status',
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'When request was submitted',
    
    -- Indexes for better performance
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_submission_date (submission_date),
    INDEX idx_contact_method (contact_method),
    INDEX idx_discipline (discipline),
    INDEX idx_timeline (timeline),
    INDEX idx_budget_range (budget_range)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

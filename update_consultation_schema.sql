-- Updated consultation_requests table to include all form fields
-- This script adds the missing columns to the existing table

-- Add new columns to consultation_requests table
ALTER TABLE consultation_requests 
ADD COLUMN IF NOT EXISTS contact_method VARCHAR(50) DEFAULT NULL COMMENT 'Preferred contact method (WhatsApp, Phone Call, Email)',
ADD COLUMN IF NOT EXISTS institution VARCHAR(200) DEFAULT NULL COMMENT 'Institution/Organization name',
ADD COLUMN IF NOT EXISTS services_required TEXT DEFAULT NULL COMMENT 'JSON array of selected services',
ADD COLUMN IF NOT EXISTS discipline VARCHAR(100) DEFAULT NULL COMMENT 'Research field/discipline',
ADD COLUMN IF NOT EXISTS project_title VARCHAR(500) DEFAULT NULL COMMENT 'Project/research title',
ADD COLUMN IF NOT EXISTS timeline VARCHAR(100) DEFAULT NULL COMMENT 'Expected timeline',
ADD COLUMN IF NOT EXISTS budget_range VARCHAR(100) DEFAULT NULL COMMENT 'Approximate budget range',
ADD COLUMN IF NOT EXISTS file_name VARCHAR(255) DEFAULT NULL COMMENT 'Uploaded file name',
ADD COLUMN IF NOT EXISTS file_path VARCHAR(500) DEFAULT NULL COMMENT 'Uploaded file path',
ADD COLUMN IF NOT EXISTS file_size INT DEFAULT NULL COMMENT 'Uploaded file size in bytes',
ADD COLUMN IF NOT EXISTS additional_notes TEXT DEFAULT NULL COMMENT 'Additional notes or questions',
ADD COLUMN IF NOT EXISTS consent_given TINYINT(1) DEFAULT 0 COMMENT 'Consent to be contacted';

-- Update the qualification column to be more descriptive
ALTER TABLE consultation_requests 
MODIFY COLUMN qualification VARCHAR(100) DEFAULT NULL COMMENT 'Academic/Professional status';

-- Update the subject column to be more descriptive
ALTER TABLE consultation_requests 
MODIFY COLUMN subject VARCHAR(500) DEFAULT NULL COMMENT 'Project/research title or subject';

-- Add indexes for better performance
ALTER TABLE consultation_requests 
ADD INDEX IF NOT EXISTS idx_contact_method (contact_method),
ADD INDEX IF NOT EXISTS idx_discipline (discipline),
ADD INDEX IF NOT EXISTS idx_timeline (timeline),
ADD INDEX IF NOT EXISTS idx_budget_range (budget_range);

-- Create a backup of existing data before major changes (optional)
-- CREATE TABLE consultation_requests_backup AS SELECT * FROM consultation_requests;

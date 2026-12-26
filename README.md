# RASA Academic Support - Contact Form Setup

## Overview
This setup includes:
- Social media icons in footer (Facebook, Twitter, LinkedIn, Instagram, WhatsApp)
- Contact form with DOCX file upload support
- Database schema for storing submissions
- PHP backend for processing form submissions

## Database Setup

1. Create the database and tables by running:
   ```sql
   mysql -u root -p < database_schema.sql
   ```

2. Configure the `RASA_DB_HOST`, `RASA_DB_NAME`, `RASA_DB_USER`, and `RASA_DB_PASS` environment variables for PHP. See [Environment configuration](#environment-configuration).

## File Structure

```
c:\xampp\htdocs\rasa\
├── index.html              # Main page with contact form
├── about.html              # About page with social media icons
├── contact_handler.php     # PHP backend for form processing
├── database_schema.sql     # Database structure
├── uploads/                # Directory for uploaded DOCX files (auto-created)
└── images/                 # Logo and other images
```

## Features Added

### Social Media Icons
- Added to footer of both index.html and about.html
- Icons: Facebook, Twitter, LinkedIn, Instagram, WhatsApp
- Hover effects with gold theme
- Links open in new tabs

### Contact Form Enhancements
- **DOCX Only Upload**: Changed from PDF/DOCX to DOCX only
- **File Validation**: PHP backend validates file type and size (max 10MB)
- **Database Storage**: All submissions stored in MySQL database
- **Proper Form Fields**: Added name attributes for all form elements

### Database Schema
- `contact_submissions` table: Main submission data
- `submission_services` table: Selected services (checkboxes)
- File paths stored for uploaded documents
- Status tracking (new, contacted, quoted, completed)

## Setup Instructions

1. **Database Setup**:
   - Import the database schema using phpMyAdmin or command line
   - Ensure MySQL user has proper permissions

2. **File Permissions**:
   - Ensure `uploads/` directory is writable by web server
   - On XAMPP, this should work automatically

3. **Testing**:
   - Open `index.html` in browser
   - Fill out the contact form
   - Upload a DOCX file (optional)
   - Submit the form
   - Check database for new entry
   - Check `uploads/` directory for uploaded file

## Social Media Links

Update the social media URLs in the HTML files:
```html
<a href="https://www.facebook.com/rasaacademic" target="_blank">
<a href="https://www.twitter.com/rasaacademic" target="_blank">
<a href="https://www.linkedin.com/company/rasa-academic-support" target="_blank">
<a href="https://www.instagram.com/rasaacademic" target="_blank">
<a href="https://wa.me/918121184095" target="_blank">
```

## Email Notifications

To enable email notifications, uncomment the mail function in `contact_handler.php`:
```php
mail($to, $subject, $message, $headers);
```

Ensure your server has proper mail configuration.

## Security Notes

- Input sanitization implemented in PHP
- File type validation (DOCX only)
- File size limit (10MB)
- Database uses prepared statements
- CSRF protection recommended for production

## Troubleshooting

1. **Form not submitting**: Check browser console for JavaScript errors
2. **File upload failing**: Check `uploads/` directory permissions
3. **Database error**: Verify database credentials and table structure
4. **Email not sending**: Check server mail configuration

## Support

For issues with:
- Database: Check MySQL logs
- PHP: Check error logs in XAMPP
- File uploads: Check PHP upload_max_filesize setting

## Environment configuration

Database and SMTP credentials are read from the PHP process environment and should not be committed:

- `RASA_DB_HOST`
- `RASA_DB_NAME`
- `RASA_DB_USER`
- `RASA_DB_PASS`
- `RASA_SMTP_USERNAME`
- `RASA_SMTP_PASSWORD`

The standalone admin login also requires `RASA_ADMIN_USERNAME` and `RASA_ADMIN_PASSWORD`. Make these variables available to PHP through the web server configuration. The admin database setup creates the required tables but does not seed a default administrator account.

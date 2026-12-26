# RASA Admin Panel

## Access Information

**Login URL:** `http://localhost/rasa/admin/`

**Credentials:**
- Username: `theadmin`
- Password: `rasa@1234`

## Features

### Admin Dashboard
- View all contact form submissions
- Track submission status (New, Contacted, Quoted, Completed)
- Download uploaded DOCX files
- Update submission status
- View submission statistics

### Security Features
- Session-based authentication
- Auto-logout on session timeout
- Protected admin pages
- Input sanitization

### Dashboard Overview
- **Total Submissions**: Count of all form submissions
- **New Submissions**: Unprocessed inquiries
- **Contacted**: Users who have been reached out to
- **Completed**: Finished consultations

### Submission Management
- View complete submission details
- Download uploaded documents
- Update status with dropdown selection
- Sort by submission date (newest first)

## File Structure

```
admin/
├── index.php          # Admin login page
├── dashboard.php      # Main admin dashboard
└── README.md         # This file
```

## Usage

1. Navigate to `http://localhost/rasa/admin/`
2. Enter credentials:
   - Username: `theadmin`
   - Password: `rasa@1234`
3. View and manage contact submissions
4. Update status as you process inquiries
5. Download uploaded files as needed

## Security Notes

- For production use, consider:
  - Database-based authentication
  - Hashed passwords
  - HTTPS enforcement
  - IP whitelisting
  - Activity logging

## Troubleshooting

- **Can't login**: Check credentials exactly as shown
- **Database errors**: Ensure database is created and configured
- **File download issues**: Check uploads directory permissions

## Logout

Click the "Logout" button in the top-right corner of the dashboard to securely end your session.

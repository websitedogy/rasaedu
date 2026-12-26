# Consultation Form Fix Summary

## Issues Identified and Resolved

### 1. Database Connection Issue
**Problem**: The PHP handler was trying to connect to database `rasa_academic` which didn't exist.
**Solution**: Updated database name to `rasa` in `consultation_handler_final.php`

### 2. Missing Database Table
**Problem**: The `consultation_requests` table didn't exist in the `rasa` database.
**Solution**: Created the complete table structure with all required columns.

### 3. Form Field Mapping
**Problem**: Need to ensure all HTML form fields map correctly to database columns.
**Solution**: Verified field mapping between HTML form and database table.

## Files Created/Modified

### Database Setup
- `setup_consultation_table.sql` - SQL script to create the consultation_requests table
- `create_consultation_table.php` - PHP script to execute the table creation

### Testing
- `check_databases.php` - Lists available databases
- `check_tables.php` - Lists tables in rasa database  
- `check_db_structure.php` - Shows table structure and field mapping
- `test_form_submission.php` - PHP script to test database insertion
- `test_consultation_form.html` - Simple HTML form for testing

### Modified
- `consultation_handler_final.php` - Updated database name from `rasa_academic` to `rasa`

## Database Schema

The `consultation_requests` table includes these columns that match the HTML form:

| Form Field | Database Column | HTML Element |
|------------|------------------|--------------|
| fullName | name | input text |
| email | email | input email |
| phone | phone | input tel |
| status | qualification | select |
| researchTitle | subject | input text |
| description | message | textarea |
| contactMethod | contact_method | select |
| institution | institution | input text |
| servicesGrid | services_required | checkboxes |
| discipline | discipline | select |
| researchTitle | project_title | input text |
| timeline | timeline | radio |
| budget | budget_range | radio |
| notes | additional_notes | textarea |
| consent | consent_given | checkbox |

## How to Test

### 1. Quick Database Test
```bash
cd c:\xampp\htdocs\rasa
C:\xampp\php\php.exe test_form_submission.php
```

### 2. Web Form Test
1. Open `http://localhost/rasa/test_consultation_form.html` in your browser
2. Fill out the form (pre-filled with test data)
3. Click "Submit Test Form"
4. Check the results for success/error messages

### 3. Original Form Test
1. Open `http://localhost/rasa/get_consultation.html` in your browser
2. Fill out the complete form
3. Submit and verify it works

## Verification Commands

### Check if table exists:
```bash
C:\xampp\php\php.exe check_tables.php
```

### Check table structure:
```bash
C:\xampp\php\php.exe check_db_structure.php
```

### Test form submission:
```bash
C:\xampp\php\php.exe test_form_submission.php
```

## Expected Results

When testing, you should see:
- ✓ Database connection successful
- ✓ Table structure verified (22 columns)
- ✓ All field mappings verified
- ✓ Test insertion successful
- ✓ Test record cleaned up

## Next Steps

1. Test the form using the provided test HTML file
2. Test the original `get_consultation.html` form
3. Verify that data is being saved correctly in the database
4. Check that file uploads work (if applicable)
5. Monitor for any additional issues during real usage

## Troubleshooting

If you encounter issues:
1. Check that XAMPP MySQL service is running
2. Verify database name is correct (`rasa`)
3. Ensure table exists using `check_tables.php`
4. Check PHP error logs for detailed error messages
5. Use the debug output from the form handler for troubleshooting

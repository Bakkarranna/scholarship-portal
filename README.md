# Scholarship Portal

A professional web application for managing and discovering scholarships. Built with PHP, MySQL, and Bootstrap 5.

## Features

### Student Features
- **User Authentication**: Secure registration and login with password hashing
- **Education Profile**: Add and manage multiple education qualifications
- **Scholarship Discovery**: 
  - View personalized recommendations based on education profile
  - Search scholarships by name, country, or degree
  - Filter scholarships by eligibility criteria
- **Dashboard**: Clean, intuitive interface for managing profile and exploring opportunities

### Admin Features
- **Scholarship Management**: 
  - Add new scholarships with comprehensive details
  - View all active scholarships
  - Delete scholarships
- **Administrative Dashboard**: Manage all scholarships in the system

## Security Features

- **SQL Injection Prevention**: Prepared statements for all database queries
- **CSRF Protection**: CSRF tokens on all forms
- **Password Security**: bcrypt password hashing with PASSWORD_DEFAULT
- **Session Management**: Secure session handling with token regeneration
- **Input Validation**: Comprehensive validation on all user inputs
- **Output Escaping**: htmlspecialchars() for preventing XSS attacks
- **Security Headers**: Content-Type, Frame-Options, XSS-Protection headers

## Technology Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5.3.2, Bootstrap Icons
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Server**: Apache (XAMPP)

## Installation & Setup

### Prerequisites
- XAMPP (or similar Apache/PHP/MySQL environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Steps

1. **Clone or Download**
   ```bash
   cd C:\xampp\htdocs
   # Clone or extract the project
   ```

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import `database.sql` to create the database and tables
   - Or run the SQL commands from database.sql directly

3. **Configure Database** (if needed)
   - Edit `config.php` with your database credentials
   - Default credentials are already set for XAMPP

4. **Access the Application**
   - Navigate to: http://localhost/scholarship_portal/
   - You'll be redirected to login page

## Default Credentials

### Admin Account
- **Email**: admin@scholarship.local
- **Password**: admin123

### Test User
Create your own account by registering on the registration page.

## File Structure

```
scholarship_portal/
├── config.php                    # Database configuration & security setup
├── login.php                     # User login page
├── register.php                  # User registration page
├── logout.php                    # Logout handler
├── navbar.php                    # Navigation bar component
├── scholarships.php              # Main scholarships dashboard
├── search.php                    # Scholarship search page
├── profile.php                   # User education profile
├── admin_add_scholarship.php     # Add scholarship (admin)
├── admin_edit_scholarship.php    # Manage scholarships (admin)
├── database.sql                  # Database schema & sample data
└── README.md                     # This file
```

## Database Schema

### Tables

#### users
- Stores user account information
- Fields: id, name, email, cnic, password, role, timestamps

#### education
- Stores user education qualifications
- Fields: id, user_id, degree, percentage, timestamps

#### scholarships
- Stores scholarship details
- Fields: id, name, institute, country, degree_required, min_percentage, benefits, timestamps

#### applications (optional)
- For tracking scholarship applications
- Fields: id, user_id, scholarship_id, status, timestamps

## Usage Guide

### For Students

1. **Register**
   - Click "Register here" on login page
   - Fill in your details (Name, Email, CNIC, Password)
   - CNIC format: XXXXX-XXXXXXX-X (e.g., 12345-1234567-1)

2. **Add Education**
   - After login, go to Profile
   - Add your degree and percentage
   - Multiple qualifications can be added

3. **View Scholarships**
   - Go to "Scholarships" to see personalized recommendations
   - Use "Search" to find specific scholarships
   - Apply for scholarships (feature in development)

### For Admins

1. **Login as Admin**
   - Use admin credentials
   - Admin menu appears in navigation bar

2. **Add Scholarship**
   - Click "Add Scholarship" in navbar
   - Fill in all scholarship details
   - Click "Add Scholarship" button

3. **Manage Scholarships**
   - Click "Manage" in navbar
   - View all scholarships
   - Delete scholarships as needed

## Security Considerations

### Authentication
- Passwords are hashed using bcrypt (PASSWORD_DEFAULT)
- Session regeneration on login
- Session validation on protected pages

### Database
- Prepared statements prevent SQL injection
- Foreign key constraints ensure data integrity
- Indexes on frequently searched columns for performance

### Input/Output
- All user input is validated
- All output is escaped to prevent XSS
- CSRF tokens on all forms

### Best Practices
- Strong password requirements (minimum 6 characters)
- Email format validation
- CNIC format validation
- Percentage range validation (0-100)

## Future Enhancements

- [ ] Scholarship application tracking system
- [ ] Email notifications
- [ ] Advanced filtering and sorting
- [ ] Scholarship scholarship guidelines/terms
- [ ] Document upload for applications
- [ ] Email verification for registration
- [ ] Forgot password functionality
- [ ] User profile picture
- [ ] Admin analytics dashboard
- [ ] Scholarship review ratings
- [ ] Application status tracking

## Troubleshooting

### Database Connection Issues
- Verify MySQL is running
- Check `config.php` database credentials
- Ensure `scholarship_portal` database exists
- Check user permissions

### Login Issues
- Verify email format
- Check capslock on password
- Ensure account is registered
- Clear browser cookies and try again

### Missing Scholarships
- Add education profile first
- Ensure percentage meets minimum requirement
- Check scholarship degree matches your qualification

## Support & Maintenance

For issues or improvements:
1. Check the error logs in Apache error.log
2. Review browser console for JavaScript errors
3. Verify database connections with phpMyAdmin
4. Test with sample admin account

## License

This project is for educational purposes.

## Last Updated

January 2026

---

**Note**: Remember to change the admin password immediately after first login for security purposes.

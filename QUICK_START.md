# Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Step 1: Import Database (1 minute)
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Go to **Import** tab
3. Choose `database.sql` from the scholarship_portal folder
4. Click **Import**

### Step 2: Access Application (1 minute)
1. Open your browser
2. Navigate to: `http://localhost/scholarship_portal/`
3. You'll be redirected to the login page

### Step 3: Login with Admin Account (1 minute)
- **Email**: admin@scholarship.local
- **Password**: admin123

### Step 4: Explore Features (2 minutes)

#### As Admin:
- Click "Add Scholarship" to create a new scholarship
- Click "Manage" to view and delete scholarships
- Check the sample scholarships that were imported

#### Create a Test Student Account:
1. Click "Register here" (or go to `/register.php`)
2. Fill in the form:
   - Name: Your Name
   - Email: yourname@example.com
   - CNIC: 12345-6789012-1 (format: XXXXX-XXXXXXX-X)
   - Password: password123
3. Click "Create Account"

#### As Student:
1. Login with your new account
2. Go to "Profile"
3. Add an education record:
   - Degree: Bachelor of Science
   - Percentage: 80
4. Go to "Scholarships" to see recommendations
5. Use "Search" to find scholarships by name, country, or degree

---

## 🔑 Important Credentials

### Default Admin Account
```
Email: admin@scholarship.local
Password: admin123
```

⚠️ **IMPORTANT**: Change this password immediately after first login!

---

## 📋 What Was Improved

### Security
- ✅ SQL injection prevention (prepared statements)
- ✅ CSRF protection (tokens on forms)
- ✅ Input validation (email, CNIC, percentage)
- ✅ Output escaping (prevents XSS)
- ✅ Session protection

### Design
- ✅ Modern Bootstrap 5 interface
- ✅ Purple/Blue gradient theme
- ✅ Responsive mobile design
- ✅ Professional card layouts
- ✅ Better error messages

### Database
- ✅ Complete schema with indexes
- ✅ Sample data for testing
- ✅ Proper relationships
- ✅ Audit timestamps

### Documentation
- ✅ Comprehensive README.md
- ✅ This quick start guide
- ✅ Refinement summary
- ✅ Code comments

---

## 🔍 Testing CNIC Format

The CNIC format is: `XXXXX-XXXXXXX-X`

**Valid Examples:**
- 12345-1234567-1
- 54321-9876543-5
- 99999-9999999-9

**Invalid Examples:**
- 12345-123456-1 (not enough digits)
- 12345-12345678-1 (too many digits)
- 1234-1234567-1 (missing first digit)

---

## 🐛 Troubleshooting

### Page shows "Database connection failed"
1. Check if MySQL is running in XAMPP Control Panel
2. Verify you imported database.sql
3. Check database credentials in config.php

### Can't login with admin account
1. Make sure database.sql was imported
2. The admin user should have been created automatically
3. Try clearing browser cookies

### Getting "Invalid request" error
1. This is a CSRF token issue
2. Try refreshing the page
3. Clear browser cache and cookies

### Scholarships not showing
1. Login as student
2. Go to Profile and add education record
3. Your percentage must meet scholarship minimum
4. Check that degree name matches scholarship requirement

---

## 📁 Important Files

| File | Purpose |
|------|---------|
| `config.php` | Database connection & security |
| `database.sql` | Database schema & sample data |
| `.htaccess` | Apache security configuration |
| `README.md` | Full documentation |
| `REFINEMENT_SUMMARY.md` | List of all improvements |

---

## 🎯 Next Steps

1. **Test the application** thoroughly
2. **Create a strong password** for admin account
3. **Add your own scholarships**
4. **Register test student accounts**
5. **Review the README.md** for full documentation

---

## 📞 Need Help?

- Check **README.md** for detailed documentation
- Review **REFINEMENT_SUMMARY.md** for all changes
- Check Apache logs if there are errors
- Verify database connection in phpMyAdmin

---

**Welcome to your improved Scholarship Portal! 🎓**

The application is now more secure, professional, and user-friendly.

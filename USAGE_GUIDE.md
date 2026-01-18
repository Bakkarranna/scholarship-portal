# Quick Start Guide - Scholarship Portal

## 🚀 Getting Started

### Prerequisites
- XAMPP with Apache & MySQL running
- Modern web browser (Chrome, Firefox, Safari, Edge)

---

## 📋 TEST ACCOUNTS

### Student Login
```
Email: ali@gmail.com
Password: Test@123456
```

### Admin Login
```
Email: admin@scholarship.local
Password: admin123
```

---

## 👤 Student Workflow

### 1. Login/Register
- Go to `localhost/scholarship_portal`
- Click "Login" or "Register"
- Create account with email, CNIC, and password
- CNIC format: `XXXXX-XXXXXXX-X` (e.g., `35202-1234567-5`)

### 2. Add Education Records
- Click "Profile" in navbar
- Fill in:
  - **Degree/Qualification**: e.g., "Bachelor of Science in Computer Science"
  - **GPA**: Enter value between 0-4.0 (e.g., 3.5)
  - **Percentile**: Auto-calculated! (GPA × 25)
    - GPA 3.5 = 87.50% percentile
    - GPA 4.0 = 100% percentile
    - GPA 2.0 = 50% percentile
- Click "Add Education"

### 3. View Recommended Scholarships
- Click "Scholarships" in navbar
- System shows scholarships matching your education level
- Displays your GPA and percentile

### 4. Search All Scholarships
- Click "Search" in navbar
- Filter by:
  - Degree (e.g., "Bachelor")
  - Country (e.g., "United Kingdom")
- Click "View Details" to see full scholarship

### 5. Apply for Scholarship
- On scholarship details page:
  - Review eligibility status
  - ✅ Green = Eligible
  - ❌ Red = Not eligible
  - Click "Apply Now" if eligible
- Application submitted! Status: Pending

### 6. Manage Your Profile
- Edit education records:
  - Click "Edit" button
  - Update degree or GPA
  - Percentile updates automatically
- Delete education records:
  - Click "Delete" button
  - Confirm action

---

## 🔐 Admin Workflow

### 1. Admin Dashboard
- Login with admin account
- Navbar shows additional options:
  - **Add Scholarship** - Create new scholarship
  - **Manage Scholarships** - Edit/delete scholarships
  - **Manage Students** - View all students

### 2. Add New Scholarship
- Click "Add Scholarship"
- Fill in:
  - **Name**: Scholarship name
  - **Institute**: University/Organization
  - **Country**: Offering country
  - **Degree Required**: e.g., "Bachelor of Science"
  - **Min. Percentage**: e.g., 75 (equivalent to GPA 3.0)
  - **Benefits**: Full description
- Click "Add Scholarship"

### 3. Manage Scholarships
- Click "Manage Scholarships"
- View all scholarships in table
- **Edit**: Update scholarship details
- **Delete**: Remove scholarship

### 4. Manage Students
- Click "Manage Students"
- View all registered students:
  - Name, email, CNIC
  - Number of education records
  - Number of applications
  - Join date
- **Edit**: Open student profile
- **Delete**: Remove student account

### 5. Edit Student Profile
- From "Manage Students" → Click "Edit"
- Update student info:
  - Name
  - Email
- Manage education records:
  - Add new record with GPA
  - Edit existing record (modal dialog)
  - Delete record
- All changes saved immediately

---

## 📊 GPA & Percentile System

### How It Works
- **GPA Scale**: 0.0 to 4.0 (Pakistan standard)
- **Percentile**: Auto-calculated as GPA × 25
- **Formula**: Percentile = GPA × 25

### Examples
| GPA | Percentile | Grade |
|-----|-----------|-------|
| 4.0 | 100% | A+ |
| 3.5 | 87.5% | A |
| 3.0 | 75% | B+ |
| 2.5 | 62.5% | B |
| 2.0 | 50% | C |
| 1.0 | 25% | D |

### Eligibility Check
- Student GPA 3.5 = 87.5% percentile
- Scholarship requires 75% minimum
- ✅ Student is ELIGIBLE

---

## 🔒 Security Features

- ✅ Secure login with bcrypt password hashing
- ✅ CSRF token protection on all forms
- ✅ SQL injection prevention (prepared statements)
- ✅ Input validation on all fields
- ✅ Output escaping (XSS protection)
- ✅ Session-based authentication
- ✅ Role-based access control

---

## 🎨 User Interface

### Design Features
- ✅ Minimal white theme (no colors)
- ✅ UAF university logo in navbar
- ✅ Responsive Bootstrap 5 layout
- ✅ Mobile-friendly navigation
- ✅ Bootstrap Icons for visual clarity
- ✅ Alert messages (success/error)
- ✅ Modal dialogs for inline editing

### Key Pages
- Login/Register
- Scholarships (recommended)
- Search (all scholarships)
- Scholarship Details
- Student Profile
- Admin Dashboard (for admins)

---

## 🐛 Troubleshooting

### Can't login?
- Verify database is running: `localhost/phpmyadmin`
- Check credentials (case-sensitive email)
- Clear browser cookies

### GPA not showing percentile?
- Ensure GPA is between 0-4.0
- Type GPA, press Tab to trigger calculation
- Page should auto-calculate (GPA × 25)

### Can't apply for scholarship?
- Add education record first (Profile page)
- Check if you meet minimum percentile requirement
- Can only apply once per scholarship

### Edit button not working?
- Make sure you're logged in as admin
- Click from "Manage Students" page
- Verify cookies are enabled

---

## 📞 Support

For issues or questions:
1. Check SYSTEM_VERIFICATION.md for technical details
2. Review database schema in database.sql
3. Check error logs in browser console (F12)

---

## ✨ Features Checklist

### Student Features
- ✅ Secure registration & login
- ✅ Add/edit/delete education records
- ✅ GPA tracking (4.0 scale)
- ✅ Auto percentile calculation
- ✅ View recommended scholarships
- ✅ Search all scholarships
- ✅ Apply for scholarships
- ✅ Check eligibility
- ✅ Manage profile

### Admin Features
- ✅ Add new scholarships
- ✅ Edit scholarships
- ✅ Delete scholarships
- ✅ View all students
- ✅ Edit student information
- ✅ Manage student education
- ✅ Delete student accounts
- ✅ Role-based access control

---

**Ready to use! Enjoy the Scholarship Portal!** 🎓

# Architecture & Flow Documentation

## 📊 Application Architecture

```
┌─────────────────────────────────────────┐
│        USER BROWSER / CLIENT             │
└──────────────────┬──────────────────────┘
                   │ HTTP/HTTPS
                   ▼
┌─────────────────────────────────────────┐
│      APACHE WEB SERVER (.htaccess)       │
│  - Security Headers                      │
│  - CORS Configuration                    │
│  - File Access Control                   │
└──────────────────┬──────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────┐
│          PHP APPLICATION LAYER            │
│  ┌─────────────────────────────────────┐ │
│  │ config.php (Security & DB Setup)   │ │
│  ├─────────────────────────────────────┤ │
│  │ Authentication Pages:               │ │
│  │ - login.php                        │ │
│  │ - register.php                     │ │
│  │ - logout.php                       │ │
│  ├─────────────────────────────────────┤ │
│  │ User Pages:                         │ │
│  │ - navbar.php (Component)           │ │
│  │ - scholarships.php (Dashboard)     │ │
│  │ - search.php (Search)              │ │
│  │ - profile.php (Education)          │ │
│  ├─────────────────────────────────────┤ │
│  │ Admin Pages:                        │ │
│  │ - admin_add_scholarship.php        │ │
│  │ - admin_edit_scholarship.php       │ │
│  └─────────────────────────────────────┘ │
└──────────────────┬──────────────────────┘
                   │ Prepared Statements
                   │ CSRF Tokens
                   ▼
┌─────────────────────────────────────────┐
│        MYSQL DATABASE LAYER              │
│  ┌─────────────────────────────────────┐ │
│  │ users (Student & Admin accounts)   │ │
│  │ education (User qualifications)    │ │
│  │ scholarships (Scholarship data)    │ │
│  │ applications (Application tracking)│ │
│  └─────────────────────────────────────┘ │
└─────────────────────────────────────────┘
```

## 🔐 Security Layers

### Layer 1: Client-Side
- HTML5 form validation
- HTTPS enforcement (via .htaccess)
- Secure cookie configuration

### Layer 2: Server-Side
- **Authentication**: Password hashing (bcrypt)
- **Authorization**: Role-based access control
- **CSRF**: Token validation on all forms
- **Input Validation**: Email, CNIC, percentage checks
- **SQL Injection Prevention**: Prepared statements
- **Session Management**: Secure session handling

### Layer 3: Database
- Foreign key constraints
- Data type validation
- Indexed queries for efficiency

### Layer 4: Infrastructure
- Apache security headers (.htaccess)
- File access restrictions
- Directory listing prevention

## 🔄 User Flow Diagrams

### Student Registration & Login Flow
```
┌─────────────────┐
│  User Arrives   │
│ (Not Logged In) │
└────────┬────────┘
         │
         ▼
    ┌────────────────┐
    │ index.php      │──► Redirects to login.php
    └────────────────┘
         
    ┌─────────────────────────┐
    │ login.php               │
    ├─────────────────────────┤
    │ [Already registered?]   │
    │ [Enter email & pass]     │
    │ [Login Button]          │
    └──────┬──────────────────┘
           │
    ┌──────┴──────────────────┐
    │                         │
    ▼ (Yes)                   ▼ (No)
┌────────────┐          ┌──────────────┐
│ Validate   │          │ Click Link:  │
│ Credentials│          │ Register     │
└──────┬─────┘          │ Here         │
       │                └──────┬───────┘
       │                       │
       ▼                       ▼
    ┌──────────────┐    ┌──────────────────┐
    │ Set Session  │    │ register.php     │
    │ Redirect to  │    ├──────────────────┤
    │ scholarships │    │ [Enter Details]  │
    └──────────────┘    │ - Name           │
                        │ - Email          │
                        │ - CNIC           │
                        │ - Password       │
                        │ [Register Button]│
                        └──────┬───────────┘
                               │
                        ┌──────▼────────┐
                        │ Hash Password │
                        │ Store in DB   │
                        │ Success Page  │
                        └──────┬────────┘
                               │
                        ┌──────▼────────┐
                        │ User can now  │
                        │ Login         │
                        └───────────────┘
```

### Student Scholarship Discovery Flow
```
┌──────────────────┐
│ Logged in User   │
└────────┬─────────┘
         │
         ▼
    ┌─────────────────────┐
    │ scholarships.php    │
    │ (Main Dashboard)    │
    └────────┬────────────┘
             │
    ┌────────┴────────────────┬──────────────┐
    │                         │              │
    ▼                         ▼              ▼
┌──────────────┐    ┌──────────────┐  ┌──────────────┐
│ No Education │    │ Has Education│  │ Has Education│
│ Profile?     │    │ Profile      │  │ No Matching  │
└──────┬───────┘    └──────┬───────┘  │ Scholarships │
       │                   │          └──────────────┘
       ▼                   ▼
  ┌─────────┐      ┌────────────────┐
  │ Alert:  │      │ Display Cards: │
  │ Add     │      │ - Name         │
  │ Education     │ - Institute    │
  │ to See  │      │ - Country      │
  │ Recommend.    │ - Min %        │
  │ Go to  │      │ [Apply Button] │
  │ Profile     └────────────────┘
  └─────────┘

Alternative: Search Flow
    ┌─────────────┐
    │ search.php  │
    │ [Keyword]   │────► Check Database
    │ [Search]    │      ├─ By Name
    │             │      ├─ By Country
    └─────────────┘      └─ By Degree
                         │
                         ▼
                    ┌──────────────┐
                    │ Display      │
                    │ Results      │
                    │ (Cards)      │
                    └──────────────┘
```

### Admin Scholarship Management Flow
```
┌──────────────────────┐
│ Admin User Logs In   │
│ (role = 'admin')     │
└──────────┬───────────┘
           │
    ┌──────▼───────────────────────┐
    │ navbar.php (Admin Menu)       │
    │ Shows 2 Extra Items:          │
    │ - Add Scholarship             │
    │ - Manage Scholarships         │
    └──────┬────────────────────────┘
           │
    ┌──────┴──────────────────┐
    │                         │
    ▼                         ▼
┌──────────────┐      ┌─────────────────┐
│ Add          │      │ Manage          │
│ Scholarship  │      │ Scholarships    │
└──────┬───────┘      └────────┬────────┘
       │                       │
       ▼                       ▼
    ┌──────────────────┐   ┌────────────┐
    │ admin_add_       │   │ admin_edit │
    │ scholarship.php  │   │ _scholar   │
    │ - Form with:     │   │ ship.php   │
    │   * Name         │   │ - List all │
    │   * Institute    │   │ - Delete   │
    │   * Country      │   │   button   │
    │   * Degree       │   │ - Count    │
    │   * Min %        │   │ - Stats    │
    │   * Benefits     │   └────────────┘
    │ - Validation     │
    │ - DB Insert      │
    └──────────────────┘
```

## 📊 Database Schema Relationships

```
┌─────────────────┐
│     USERS       │ (Student & Admin)
├─────────────────┤
│ id (PK)         │◄──┐
│ name            │   │ (One-to-Many)
│ email (UNIQUE)  │   │
│ password        │   │ ┌──────────────────┐
│ role            │   └─│   EDUCATION      │
│ created_at      │     ├──────────────────┤
│ updated_at      │     │ id (PK)          │
└─────────────────┘     │ user_id (FK)     │
                        │ degree           │
                        │ percentage       │
                        │ created_at       │
                        │ updated_at       │
                        └──────────────────┘

┌──────────────────────┐     ┌─────────────────┐
│   SCHOLARSHIPS       │◄────│  APPLICATIONS   │
├──────────────────────┤ (One-to-Many)
│ id (PK)              │     │ id (PK)         │
│ name                 │     │ user_id (FK)    │
│ institute            │     │ scholar_id(FK)  │
│ country              │     │ status          │
│ degree_required      │     │ application_date│
│ min_percentage       │     │ updated_at      │
│ benefits             │     │                 │
│ created_at           │     └─────────────────┘
│ updated_at           │
└──────────────────────┘
```

## 🔐 CSRF Protection Flow

```
┌─────────────────────────────────────┐
│ User Request (GET page.php)          │
└────────────┬────────────────────────┘
             │
             ▼
    ┌──────────────────────┐
    │ config.php           │
    │ Checks: isset        │
    │ ($_SESSION['csrf'])  │
    └──────────┬───────────┘
               │
        ┌──────┴──────┐
        │             │
        ▼ (No)        ▼ (Yes)
    ┌──────┐      ┌──────┐
    │ Gen. │      │ Use  │
    │ New  │      │ Exist│
    │ Token│      │ Token│
    └──────┘      └──────┘
        │            │
        └────┬───────┘
             │
             ▼
    ┌────────────────────┐
    │ Render form with   │
    │ hidden token field │
    └────────┬───────────┘
             │
             ▼
    ┌────────────────────┐
    │ User Submit Form   │
    │ (POST + Token)     │
    └────────┬───────────┘
             │
             ▼
    ┌────────────────────────────┐
    │ Validate token:            │
    │ hash_equals(              │
    │   $_POST['csrf_token'],    │
    │   $_SESSION['csrf_token']  │
    │ )                          │
    └────────┬───────────────────┘
             │
        ┌────┴────┐
        │          │
        ▼ (Match)  ▼ (No Match)
    ┌──────┐   ┌────────┐
    │ Allow│   │ Reject │
    │ Form │   │ Form   │
    │ Process   │ Error  │
    └──────┘   └────────┘
```

## 🛡️ SQL Injection Prevention

```
BEFORE (Vulnerable):
┌────────────────────────────────┐
│ $email = $_GET['email'];        │
│ $sql = "SELECT * FROM users    │
│         WHERE email = '$email'";│
│ Result: SQL INJECTION POSSIBLE  │
└────────────────────────────────┘

AFTER (Protected):
┌────────────────────────────────┐
│ $email = $_GET['email'];        │
│ $stmt = $conn->prepare(         │
│   "SELECT * FROM users          │
│    WHERE email = ?"             │
│ );                              │
│ $stmt->bind_param('s', $email); │
│ $stmt->execute();               │
│ Result: SAFE - No injection     │
└────────────────────────────────┘

Why It's Safe:
- SQL and data are separated
- User input never interpreted as SQL
- Parameters bound at execute time
```

## 📱 Responsive Design Breakpoints

```
Mobile First (Bootstrap 5):
- XS (< 576px):  Full width
- SM (576px+):   2 columns on cards
- MD (768px+):   3 columns on cards
- LG (992px+):   4 columns on cards
- XL (1200px+):  Full optimized layout
- XXL (1400px+): Maximum width container
```

## 🎯 User Access Control Matrix

```
┌──────────────────┬──────────┬─────────┐
│ Page             │ Student  │ Admin   │
├──────────────────┼──────────┼─────────┤
│ index.php        │ Redirect │ Redirect│
│ login.php        │ ✓        │ ✓       │
│ register.php     │ ✓        │ ✓       │
│ scholarships.php │ ✓        │ ✓       │
│ search.php       │ ✓        │ ✓       │
│ profile.php      │ ✓        │ ✓       │
│ navbar.php       │ ✓        │ ✓       │
│ admin_add_*.php  │ ✗        │ ✓       │
│ admin_edit_*.php │ ✗        │ ✓       │
│ logout.php       │ ✓        │ ✓       │
└──────────────────┴──────────┴─────────┘

✓ = Accessible
✗ = Redirected to scholarships.php
```

---

This document provides a complete visual and structural overview of the Scholarship Portal application architecture, flows, and security measures.

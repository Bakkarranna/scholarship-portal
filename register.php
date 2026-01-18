<?php 
include 'config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: scholarships.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $cnic = trim($_POST['cnic'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validation
        if (empty($name) || empty($email) || empty($cnic) || empty($password)) {
            $error = 'All fields are required.';
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } else if (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } else if ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } else if (!preg_match('/^\d{5}-\d{7}-\d{1}$/', $cnic)) {
            $error = 'Invalid CNIC format. Use format: XXXXX-XXXXXXX-X';
        } else {
            // Check if email already exists
            $existing = get_single_row($conn, "SELECT id FROM users WHERE email = ?", [$email]);
            if ($existing) {
                $error = 'Email already registered. Please login or use another email.';
            } else {
                // Hash password and insert user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                if (execute_query($conn, "INSERT INTO users (name, email, cnic, password, role) VALUES (?, ?, ?, ?, 'student')", 
                    [$name, $email, $cnic, $hashed_password])) {
                    $success = 'Registration successful! You can now <a href="login.php">login</a>.';
                    error_log("New user registered: " . $email);
                } else {
                    $error = 'Registration failed. Please try again.';
                    error_log("Registration error for email: " . $email);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Scholarship Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        html, body {
            height: 100% !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        body {
            background: white !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .register-container {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 450px;
            width: 100%;
            margin: 0 !important;
        }
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .register-header h2 {
            color: #333;
            font-weight: 600;
        }
        .register-header img {
            max-width: 100%;
            height: auto;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .form-control:focus {
            border-color: #999;
            box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.1);
        }
        .btn-register {
            background: #333;
            border: none;
            padding: 10px;
            font-weight: 600;
            color: white;
            width: 100%;
        }
        .btn-register:hover {
            background: #555;
            color: white;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #333;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .form-text {
            font-size: 0.85rem;
            color: #666;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="register-container">
        <div class="register-header">
            <img src="https://www.freelogovectors.net/wp-content/uploads/2022/03/uaf-logo-university-of-agriculture_freelogovectors.net_.png" 
                 alt="UAF Logo" style="height: 60px; margin-bottom: 15px;">
            <h2><i class="bi bi-mortarboard"></i> Scholarship Portal</h2>
            <p class="text-muted">Create your account</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" 
                       placeholder="Enter your full name" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" 
                       placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label for="cnic" class="form-label">CNIC</label>
                <input type="text" class="form-control" id="cnic" name="cnic" 
                       placeholder="Format: XXXXX-XXXXXXX-X" required>
                <small class="form-text">Format: XXXXX-XXXXXXX-X (e.g., 12345-6789012-1)</small>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" 
                       placeholder="At least 6 characters" required>
                <small class="form-text">Minimum 6 characters for security</small>
            </div>

            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                       placeholder="Re-enter your password" required>
            </div>

            <button type="submit" class="btn btn-register w-100 mb-3">
                <i class="bi bi-person-plus"></i> Create Account
            </button>
        </form>

        <div class="login-link">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

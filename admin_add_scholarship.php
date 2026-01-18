<?php 
include 'config.php'; 
include 'navbar.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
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
        $institute = trim($_POST['institute'] ?? '');
        $country = trim($_POST['country'] ?? '');
        $degree_required = trim($_POST['degree_required'] ?? '');
        $min_percentage = trim($_POST['min_percentage'] ?? '');
        $benefits = trim($_POST['benefits'] ?? '');
        
        // Validation
        if (empty($name) || empty($institute) || empty($country) || empty($degree_required) || 
            empty($min_percentage) || empty($benefits)) {
            $error = 'All fields are required.';
        } else if (!is_numeric($min_percentage) || $min_percentage < 0 || $min_percentage > 100) {
            $error = 'Minimum percentage must be a number between 0 and 100.';
        } else {
            if (execute_query($conn, "INSERT INTO scholarships (name, institute, country, degree_required, min_percentage, benefits) 
                                       VALUES (?, ?, ?, ?, ?, ?)", 
                [$name, $institute, $country, $degree_required, $min_percentage, $benefits])) {
                $success = 'Scholarship added successfully!';
            } else {
                $error = 'Failed to add scholarship. Please try again.';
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
    <title>Add Scholarship - Scholarship Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .admin-hero {
            background: white;
            padding: 40px 0;
            color: #333;
            margin-bottom: 40px;
            border-bottom: 1px solid #e0e0e0;
        }
        .form-card {
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 30px;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="admin-hero">
        <h2><i class="bi bi-plus-circle"></i> Add New Scholarship</h2>
        <p class="lead">Create a new scholarship opportunity</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <form method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Scholarship Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   placeholder="e.g., Merit Excellence Scholarship" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="institute" class="form-label">Institute/Organization <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="institute" name="institute" 
                                   placeholder="e.g., Cambridge University" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="country" name="country" 
                                   placeholder="e.g., United Kingdom" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="degree_required" class="form-label">Required Degree <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="degree_required" name="degree_required" 
                                   placeholder="e.g., Bachelor of Science" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="min_percentage" class="form-label">Minimum Percentage Required <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="min_percentage" name="min_percentage" 
                               placeholder="0-100" min="0" max="100" step="0.01" required>
                    </div>

                    <div class="mb-4">
                        <label for="benefits" class="form-label">Scholarship Benefits <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="benefits" name="benefits" rows="5" 
                                  placeholder="Describe the benefits, coverage, and other details..." required></textarea>
                        <small class="text-muted">Include tuition coverage, stipend, duration, and any other relevant information</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                        <a href="admin_edit_scholarship.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-plus-lg"></i> Add Scholarship
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

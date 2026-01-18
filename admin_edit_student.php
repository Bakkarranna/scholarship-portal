<?php 
include 'config.php'; 
include 'navbar.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: scholarships.php");
    exit();
}

$student_id = (int)($_GET['id'] ?? 0);
$error = '';
$success = '';

if ($student_id <= 0) {
    header("Location: admin_manage_students.php");
    exit();
}

// Get student details
$student = get_single_row($conn, "SELECT id, name, email, cnic FROM users WHERE id = ? AND role = 'student'", [$student_id]);

if (!$student) {
    header("Location: admin_manage_students.php");
    exit();
}

// Handle student info update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_student'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        
        if (empty($name) || empty($email)) {
            $error = 'Name and email are required.';
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } else {
            if (execute_query($conn, "UPDATE users SET name = ?, email = ? WHERE id = ?", 
                [$name, $email, $student_id])) {
                $success = 'Student information updated successfully!';
                $student = get_single_row($conn, "SELECT id, name, email, cnic FROM users WHERE id = ?", [$student_id]);
            } else {
                $error = 'Failed to update student information.';
            }
        }
    }
}

// Handle education record update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_education'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $edu_id = (int)($_POST['edu_id'] ?? 0);
        $degree = trim($_POST['degree'] ?? '');
        $gpa = trim($_POST['gpa'] ?? '');
        
        if ($edu_id <= 0 || empty($degree) || empty($gpa)) {
            $error = 'All fields are required.';
        } else if (!is_numeric($gpa) || $gpa < 0 || $gpa > 4.0) {
            $error = 'GPA must be between 0 and 4.0.';
        } else {
            if (execute_query($conn, "UPDATE education SET degree = ?, gpa = ? WHERE id = ? AND user_id = ?", 
                [$degree, $gpa, $edu_id, $student_id])) {
                $success = 'Education record updated successfully!';
            } else {
                $error = 'Failed to update education record.';
            }
        }
    }
}

// Handle education record deletion
if (isset($_GET['delete_edu'])) {
    $delete_edu_id = (int)$_GET['delete_edu'];
    
    if (!hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        if (execute_query($conn, "DELETE FROM education WHERE id = ? AND user_id = ?", [$delete_edu_id, $student_id])) {
            $success = 'Education record deleted successfully!';
        } else {
            $error = 'Failed to delete education record.';
        }
    }
}

// Get student's education records
$edu_result = $conn->prepare("SELECT id, degree, gpa, percentile FROM education WHERE user_id = ? ORDER BY gpa DESC");
$edu_result->bind_param('i', $student_id);
$edu_result->execute();
$educations = $edu_result->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Scholarship Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .hero-section {
            background: white;
            padding: 60px 0;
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
            margin-bottom: 30px;
        }
        .table-responsive {
            border-radius: 4px;
            overflow: hidden;
        }
        .badge-info {
            background: #666;
            color: white;
            font-size: 0.85rem;
            padding: 5px 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="hero-section">
        <h1 class="mb-2"><i class="bi bi-person-badge"></i> Edit Student Profile</h1>
        <p class="lead text-muted">Manage student information and education records</p>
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

    <div class="row">
        <div class="col-lg-6">
            <div class="form-card">
                <h4 class="mb-4"><i class="bi bi-info-circle"></i> Student Information</h4>
                
                <form method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="update_student" value="1">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?= htmlspecialchars($student['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($student['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="cnic" class="form-label">CNIC</label>
                        <input type="text" class="form-control" id="cnic" 
                               value="<?= htmlspecialchars($student['cnic']) ?>" readonly style="background: #f8f9fa;">
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-check-lg"></i> Update Information
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-card">
                <h4 class="mb-4"><i class="bi bi-plus-circle"></i> Add Education Record</h4>
                
                <form method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    
                    <div class="mb-3">
                        <label for="degree" class="form-label">Degree/Qualification</label>
                        <input type="text" class="form-control" id="degree" name="degree" 
                               placeholder="e.g., Bachelor of Science" required>
                        <small class="text-muted">Enter degree or qualification</small>
                    </div>

                    <div class="mb-3">
                        <label for="gpa" class="form-label">GPA (4.0 Scale)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="gpa" name="gpa" 
                                   placeholder="0.0" min="0" max="4.0" step="0.01" required
                                   oninput="updatePercentile()">
                            <span class="input-group-text" style="background: white; border-left: 0;">
                                <small>/ 4.0</small>
                            </span>
                        </div>
                        <small class="text-muted">Enter GPA on 4.0 scale</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Percentile (Auto-calculated)</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="percentile" 
                                   placeholder="0" readonly style="background: #f8f9fa;">
                            <span class="input-group-text" style="background: white; border-left: 0;">
                                <small>%</small>
                            </span>
                        </div>
                        <small class="text-muted">GPA × 25 = Percentile</small>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-plus-lg"></i> Add Education
                    </button>
                </form>

                <script>
                    function updatePercentile() {
                        const gpaInput = document.getElementById('gpa');
                        const percentileInput = document.getElementById('percentile');
                        const gpa = parseFloat(gpaInput.value);
                        
                        if (!isNaN(gpa) && gpa >= 0 && gpa <= 4.0) {
                            const percentile = (gpa * 25).toFixed(2);
                            percentileInput.value = percentile;
                        } else {
                            percentileInput.value = '';
                        }
                    }
                </script>
            </div>
        </div>
    </div>

    <div class="form-card">
        <h4 class="mb-4"><i class="bi bi-list-ul"></i> Education Records</h4>
        
        <?php if (empty($educations)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No education records yet.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><i class="bi bi-book"></i> Degree</th>
                            <th class="text-center"><i class="bi bi-mortarboard"></i> GPA</th>
                            <th class="text-center"><i class="bi bi-percent"></i> Percentile</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($educations as $edu): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($edu['degree']) ?></strong>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">
                                    <?= htmlspecialchars(number_format($edu['gpa'], 2)) ?>/4.0
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge" style="background: #666; color: white;">
                                    <?= htmlspecialchars(number_format($edu['percentile'], 2)) ?>%
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" 
                                        data-bs-target="#editModal<?= $edu['id'] ?>">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <a href="?id=<?= $student_id ?>&delete_edu=<?= $edu['id'] ?>&csrf_token=<?= htmlspecialchars($_SESSION['csrf_token']) ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?= $edu['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Education Record</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="update_education" value="1">
                                        <input type="hidden" name="edu_id" value="<?= $edu['id'] ?>">
                                        
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Degree/Qualification</label>
                                                <input type="text" class="form-control" name="degree" 
                                                       value="<?= htmlspecialchars($edu['degree']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">GPA (4.0 Scale)</label>
                                                <input type="number" class="form-control" name="gpa" 
                                                       value="<?= htmlspecialchars($edu['gpa']) ?>" 
                                                       min="0" max="4.0" step="0.01" required>
                                            </div>
                                        </div>
                                        
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-dark">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-4">
        <a href="admin_manage_students.php" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left"></i> Back to Students
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

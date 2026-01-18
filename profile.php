<?php 
include 'config.php'; 
include 'navbar.php';

$user_id = $_SESSION['user_id'] ?? null;
$error = '';
$success = '';

if (!$user_id) {
    header("Location: login.php");
    exit();
}

// Handle education form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $degree = trim($_POST['degree'] ?? '');
        $gpa = trim($_POST['gpa'] ?? '');
        
        if (empty($degree) || empty($gpa)) {
            $error = 'All fields are required.';
        } else if (!is_numeric($gpa) || $gpa < 0 || $gpa > 4.0) {
            $error = 'GPA must be a number between 0 and 4.0.';
        } else {
            if (execute_query($conn, "INSERT INTO education (user_id, degree, gpa) VALUES (?, ?, ?)", 
                [$user_id, $degree, $gpa])) {
                $success = 'Education record added successfully!';
            } else {
                $error = 'Failed to add education record.';
            }
        }
    }
}

// Handle deletion
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    if (execute_query($conn, "DELETE FROM education WHERE id = ? AND user_id = ?", [$delete_id, $user_id])) {
        $success = 'Education record deleted successfully!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Scholarship Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .profile-section {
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
        .table-responsive {
            border-radius: 4px;
            overflow: hidden;
        }
        .education-table {
            font-size: 0.95rem;
        }
        .education-table tbody tr {
            vertical-align: middle;
        }
        .badge-percentage {
            background: #333;
            color: white;
            font-size: 0.85rem;
            padding: 5px 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="profile-section">
        <h2><i class="bi bi-person-badge"></i> Education Profile</h2>
        <p class="lead">Manage your educational qualifications</p>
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
                <h5 class="mb-4"><i class="bi bi-plus-circle"></i> Add Education Record</h5>
                
                <form method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    
                    <div class="mb-3">
                        <label for="degree" class="form-label">Degree/Qualification</label>
                        <input type="text" class="form-control" id="degree" name="degree" 
                               placeholder="e.g., Bachelor of Science, Intermediate" required>
                        <small class="text-muted">Enter your degree or highest qualification</small>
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
                        <small class="text-muted">Enter your GPA on 4.0 scale</small>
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
                        <small class="text-muted">Calculated automatically: GPA × 25 = Percentile</small>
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

        <div class="col-lg-6">
            <div class="form-card">
                <h5 class="mb-4"><i class="bi bi-info-circle"></i> Your Information</h5>
                
                <?php
                $user_info = get_single_row($conn, "SELECT name, email, cnic FROM users WHERE id = ?", [$user_id]);
                ?>
                
                <div class="mb-3">
                    <label class="form-label text-muted">Full Name</label>
                    <p class="h6"><?= htmlspecialchars($user_info['name'] ?? 'N/A') ?></p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Email Address</label>
                    <p class="h6"><?= htmlspecialchars($user_info['email'] ?? 'N/A') ?></p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">CNIC</label>
                    <p class="h6"><?= htmlspecialchars($user_info['cnic'] ?? 'N/A') ?></p>
                </div>

                <hr>
                
                <p class="small text-muted">
                    <i class="bi bi-shield-lock"></i> Your information is secure and only used for scholarship matching.
                </p>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="form-card">
                <h5 class="mb-4"><i class="bi bi-list-ul"></i> Your Education Records</h5>
                
                <?php
                $edu_result = $conn->prepare("SELECT id, degree, gpa, percentile FROM education WHERE user_id = ? ORDER BY gpa DESC");
                $edu_result->bind_param('i', $user_id);
                $edu_result->execute();
                $educations = $edu_result->get_result()->fetch_all(MYSQLI_ASSOC);
                ?>

                <?php if (empty($educations)): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No education records yet. Add your first qualification above.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover education-table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th><i class="bi bi-book"></i> Degree</th>
                                    <th class="text-center"><i class="bi bi-mortarboard"></i> GPA</th>
                                    <th class="text-center"><i class="bi bi-percent"></i> Percentile</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($educations as $edu): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($edu['degree']) ?></strong>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-percentage">
                                            <?= htmlspecialchars(number_format($edu['gpa'], 2)) ?>/4.0
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge" style="background: #666; color: white;">
                                            <?= htmlspecialchars(number_format($edu['percentile'], 2)) ?>%
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="?delete=<?= $edu['id'] ?>" class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

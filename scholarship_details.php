<?php 
include 'config.php'; 
include 'navbar.php';

$user_id = $_SESSION['user_id'] ?? null;
$scholarship_id = (int)($_GET['id'] ?? 0);
$error = '';
$success = '';

if (!$user_id) {
    header("Location: login.php");
    exit();
}

if ($scholarship_id <= 0) {
    header("Location: scholarships.php");
    exit();
}

// Get scholarship details
$scholarship = get_single_row($conn, 
    "SELECT id, name, institute, country, degree_required, min_percentage, benefits 
     FROM scholarships WHERE id = ?", 
    [$scholarship_id]
);

if (!$scholarship) {
    header("Location: scholarships.php");
    exit();
}

// Check if user already applied
$existing_app = get_single_row($conn,
    "SELECT id, status FROM applications WHERE user_id = ? AND scholarship_id = ?",
    [$user_id, $scholarship_id]
);

// Handle application submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else if ($existing_app) {
        $error = 'You have already applied for this scholarship.';
    } else {
        if (execute_query($conn, "INSERT INTO applications (user_id, scholarship_id, status) VALUES (?, ?, 'pending')", 
            [$user_id, $scholarship_id])) {
            $success = 'Application submitted successfully! We will review your application soon.';
            $existing_app = get_single_row($conn, "SELECT id, status FROM applications WHERE user_id = ? AND scholarship_id = ?", [$user_id, $scholarship_id]);
        } else {
            $error = 'Failed to submit application. Please try again.';
        }
    }
}

// Get user's best education record
$user_edu = get_single_row($conn,
    "SELECT degree, gpa, percentile FROM education WHERE user_id = ? ORDER BY gpa DESC LIMIT 1",
    [$user_id]
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($scholarship['name']) ?> - Scholarship Portal</title>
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
        .detail-card {
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 30px;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        .requirement-badge {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .eligibility-status {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .eligibility-yes {
            background: #e8f5e9;
            border-left: 4px solid #4caf50;
            color: #2e7d32;
        }
        .eligibility-no {
            background: #ffebee;
            border-left: 4px solid #f44336;
            color: #c62828;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="hero-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-2"><i class="bi bi-award-fill"></i> <?= htmlspecialchars($scholarship['name']) ?></h1>
                <p class="lead text-muted mb-0"><i class="bi bi-building"></i> <?= htmlspecialchars($scholarship['institute']) ?></p>
            </div>
            <div class="col-md-4 text-end">
                <div class="badge bg-dark" style="font-size: 1rem; padding: 10px 15px;">
                    <i class="bi bi-percent"></i> Min. <?= htmlspecialchars($scholarship['min_percentage']) ?>%
                </div>
            </div>
        </div>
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
        <div class="col-lg-8">
            <div class="detail-card">
                <h4 class="mb-4"><i class="bi bi-info-circle"></i> Scholarship Details</h4>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="requirement-badge">
                            <strong><i class="bi bi-geo-alt"></i> Country</strong><br>
                            <span><?= htmlspecialchars($scholarship['country']) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="requirement-badge">
                            <strong><i class="bi bi-mortarboard"></i> Degree Required</strong><br>
                            <span><?= htmlspecialchars($scholarship['degree_required']) ?></span>
                        </div>
                    </div>
                </div>

                <div class="requirement-badge">
                    <strong><i class="bi bi-star"></i> Benefits</strong><br>
                    <p class="mt-2 mb-0" style="line-height: 1.8;">
                        <?= nl2br(htmlspecialchars($scholarship['benefits'])) ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="detail-card">
                <h4 class="mb-4"><i class="bi bi-clipboard-check"></i> Your Eligibility</h4>
                
                <?php if ($user_edu): ?>
                    <div class="mb-4">
                        <p class="text-muted small mb-2">Your Education</p>
                        <strong><?= htmlspecialchars($user_edu['degree']) ?></strong><br>
                        <span class="badge badge-secondary">
                            GPA: <?= htmlspecialchars(number_format($user_edu['gpa'], 2)) ?>/4.0 
                            (<?= htmlspecialchars(number_format($user_edu['percentile'], 2)) ?>%)
                        </span>
                    </div>

                    <?php 
                    $meets_percentage = $user_edu['percentile'] >= $scholarship['min_percentage'];
                    $meets_degree = stripos($scholarship['degree_required'], $user_edu['degree']) !== false || 
                                   stripos($user_edu['degree'], 'bachelor') !== false && stripos($scholarship['degree_required'], 'bachelor') !== false;
                    $eligible = $meets_percentage && $meets_degree;
                    ?>

                    <div class="eligibility-status <?= $meets_percentage ? 'eligibility-yes' : 'eligibility-no' ?>">
                        <small>
                            <?php if ($meets_percentage): ?>
                                <i class="bi bi-check-circle"></i> Your percentile (<?= htmlspecialchars(number_format($user_edu['percentile'], 2)) ?>%) 
                                meets minimum requirement (<?= htmlspecialchars($scholarship['min_percentage']) ?>%)
                            <?php else: ?>
                                <i class="bi bi-x-circle"></i> Your percentile (<?= htmlspecialchars(number_format($user_edu['percentile'], 2)) ?>%) 
                                is below minimum requirement (<?= htmlspecialchars($scholarship['min_percentage']) ?>%)
                            <?php endif; ?>
                        </small>
                    </div>

                    <div class="eligibility-status <?= $meets_degree ? 'eligibility-yes' : 'eligibility-no' ?>">
                        <small>
                            <?php if ($meets_degree): ?>
                                <i class="bi bi-check-circle"></i> Your degree matches the requirement
                            <?php else: ?>
                                <i class="bi bi-x-circle"></i> Your degree may not match requirement
                            <?php endif; ?>
                        </small>
                    </div>

                    <?php if ($existing_app): ?>
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Application Status:</strong> 
                            <span class="badge bg-info"><?= ucfirst(htmlspecialchars($existing_app['status'])) ?></span>
                        </div>
                    <?php elseif ($eligible): ?>
                        <form method="POST" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-send"></i> Apply Now
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-triangle"></i> 
                            <small>You don't meet the eligibility criteria for this scholarship.</small>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-circle"></i> 
                        Please <a href="profile.php" class="alert-link">add your education details</a> to check eligibility and apply.
                    </div>
                <?php endif; ?>
            </div>

            <div class="detail-card">
                <a href="javascript:history.back()" class="btn btn-outline-dark w-100">
                    <i class="bi bi-arrow-left"></i> Go Back
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php 
include 'config.php'; 
include 'navbar.php'; 

$user_id = $_SESSION['user_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Scholarships - Scholarship Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .scholarship-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .scholarship-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .scholarship-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #333;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .hero-section {
            background: white;
            padding: 60px 0;
            color: #333;
            margin-bottom: 40px;
            border-bottom: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="hero-section">
        <h1 class="mb-3"><i class="bi bi-bookmark-star"></i> Recommended Scholarships</h1>
        <p class="lead">Based on your educational profile</p>
    </div>

    <?php
    if (!$user_id) {
        echo '<div class="alert alert-warning" role="alert">';
        echo '<i class="bi bi-exclamation-triangle"></i> Please <a href="login.php">login</a> to view recommended scholarships.';
        echo '</div>';
    } else {
        // Get user's education details
        $edu_result = $conn->prepare("SELECT degree, gpa, percentile FROM education WHERE user_id = ? ORDER BY gpa DESC LIMIT 1");
        $edu_result->bind_param('i', $user_id);
        $edu_result->execute();
        $edu_data = $edu_result->get_result()->fetch_assoc();
        
        if ($edu_data):
            // Get scholarships matching user's profile
            $search_term = '%' . $edu_data['degree'] . '%';
            $min_percentage = $edu_data['percentile'];
            
            $stmt = $conn->prepare("SELECT id, name, institute, country, degree_required, min_percentage, benefits 
                                    FROM scholarships 
                                    WHERE degree_required LIKE ? AND min_percentage <= ? 
                                    ORDER BY min_percentage DESC");
            $stmt->bind_param('si', $search_term, $min_percentage);
            $stmt->execute();
            $scholarships = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        ?>
    
    <div class="mb-4">
        <p class="text-muted">
            <i class="bi bi-info-circle"></i> 
            Showing scholarships for <strong><?= htmlspecialchars($edu_data['degree']) ?></strong> 
            (Your GPA: <strong><?= htmlspecialchars(number_format($edu_data['gpa'], 2)) ?>/4.0</strong>, 
            Percentile: <strong><?= htmlspecialchars(number_format($edu_data['percentile'], 2)) ?>%</strong>)
        </p>
    </div>

    <div class="row">
        <?php if (empty($scholarships)): ?>
            <div class="col-12">
                <div class="alert alert-info" role="alert">
                    <i class="bi bi-info-circle"></i> No scholarships found matching your profile. 
                    <a href="search.php">Try searching</a> for other scholarships.
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($scholarships as $row): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card scholarship-card border-0 shadow-sm position-relative">
                    <div class="scholarship-badge">
                        <?= htmlspecialchars($row['min_percentage']) ?>% Required
                    </div>
                    <div class="card-body">
                        <h5 class="card-title text-primary">
                            <i class="bi bi-award-fill"></i> <?= htmlspecialchars($row['name']) ?>
                        </h5>
                        <p class="card-text text-muted small mb-3">
                            <i class="bi bi-building"></i> <?= htmlspecialchars($row['institute']) ?>
                        </p>
                        <hr>
                        <p class="card-text">
                            <strong>Country:</strong> <span class="badge bg-light text-dark"><?= htmlspecialchars($row['country']) ?></span><br>
                            <strong>Degree:</strong> <?= htmlspecialchars($row['degree_required']) ?>
                        </p>
                        <p class="card-text small text-secondary">
                            <strong>Benefits:</strong><br>
                            <?= htmlspecialchars(substr($row['benefits'], 0, 80)) ?>...
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <a href="scholarship_details.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-dark w-100">
                            <i class="bi bi-arrow-right-circle"></i> Apply Now
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

        <?php else: ?>
            <div class="alert alert-warning" role="alert">
                <i class="bi bi-exclamation-circle"></i> 
                Please <a href="profile.php" class="alert-link">add your education details</a> to see recommended scholarships.
            </div>
        <?php endif; ?>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

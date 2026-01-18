<?php 
include 'config.php'; 
include 'navbar.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: scholarships.php");
    exit();
}

$success = '';
$error = '';

// Handle deletion
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    if (execute_query($conn, "DELETE FROM scholarships WHERE id = ?", [$delete_id])) {
        $success = 'Scholarship deleted successfully!';
    } else {
        $error = 'Failed to delete scholarship.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Scholarships - Scholarship Portal</title>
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
        .scholarship-table {
            border-collapse: collapse;
            width: 100%;
        }
        .table-wrapper {
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="admin-hero">
        <h2><i class="bi bi-pencil-square"></i> Manage Scholarships</h2>
        <p class="lead">Edit or delete existing scholarships</p>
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

    <div class="mb-4">
        <a href="admin_add_scholarship.php" class="btn btn-dark">
            <i class="bi bi-plus-circle"></i> Add New Scholarship
        </a>
    </div>

    <?php
    // Get all scholarships
    $stmt = $conn->prepare("SELECT id, name, institute, country, degree_required, min_percentage, benefits FROM scholarships ORDER BY name ASC");
    $stmt->execute();
    $scholarships = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    ?>

    <div class="table-wrapper">
        <?php if (empty($scholarships)): ?>
            <div class="p-4 text-center">
                <p class="text-muted mb-3">
                    <i class="bi bi-inbox"></i><br>
                    No scholarships found. <a href="admin_add_scholarship.php">Add one now</a>.
                </p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover scholarship-table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><i class="bi bi-award"></i> Scholarship Name</th>
                            <th><i class="bi bi-building"></i> Institute</th>
                            <th><i class="bi bi-globe"></i> Country</th>
                            <th><i class="bi bi-percent"></i> Min %</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($scholarships as $scholarship): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($scholarship['name']) ?></strong><br>
                                <small class="text-muted">
                                    <?= htmlspecialchars(substr($scholarship['benefits'], 0, 50)) ?>...
                                </small>
                            </td>
                            <td><?= htmlspecialchars($scholarship['institute']) ?></td>
                            <td>
                                <span class="badge bg-light text-dark"><?= htmlspecialchars($scholarship['country']) ?></span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark"><?= htmlspecialchars($scholarship['min_percentage']) ?>%</span>
                            </td>
                            <td class="text-end">
                                <a href="?delete=<?= $scholarship['id'] ?>" class="btn btn-sm btn-secondary" 
                                   onclick="return confirm('Are you sure you want to delete this scholarship?')">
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

    <div class="mt-4">
        <p class="text-muted small">
            <i class="bi bi-info-circle"></i> 
            Total Scholarships: <strong><?= count($scholarships) ?></strong>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

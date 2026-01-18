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

// Handle student deletion
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    
    if (!hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else if ($delete_id == $_SESSION['user_id']) {
        $error = 'You cannot delete your own admin account.';
    } else {
        // Delete associated records first
        execute_query($conn, "DELETE FROM education WHERE user_id = ?", [$delete_id]);
        execute_query($conn, "DELETE FROM applications WHERE user_id = ?", [$delete_id]);
        
        if (execute_query($conn, "DELETE FROM users WHERE id = ? AND role = 'student'", [$delete_id])) {
            $success = 'Student deleted successfully!';
        } else {
            $error = 'Failed to delete student.';
        }
    }
}

// Get all students
$students_result = $conn->prepare("
    SELECT u.id, u.name, u.email, u.cnic, u.created_at, 
           COUNT(DISTINCT e.id) as edu_count, COUNT(DISTINCT a.id) as app_count
    FROM users u
    LEFT JOIN education e ON u.id = e.user_id
    LEFT JOIN applications a ON u.id = a.user_id
    WHERE u.role = 'student'
    GROUP BY u.id
    ORDER BY u.created_at DESC
");
$students_result->execute();
$students = $students_result->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Scholarship Portal</title>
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
        .table-card {
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        .table-responsive {
            border-radius: 0;
        }
        .student-table {
            font-size: 0.95rem;
        }
        .student-table tbody tr {
            vertical-align: middle;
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
        <h1 class="mb-3"><i class="bi bi-people"></i> Manage Students</h1>
        <p class="lead">View, edit, and manage student profiles</p>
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

    <div class="table-card">
        <div class="table-responsive">
            <?php if (empty($students)): ?>
                <div class="p-5 text-center">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #999;"></i>
                    <p class="mt-3 text-muted">No students registered yet</p>
                </div>
            <?php else: ?>
                <table class="table table-hover student-table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><i class="bi bi-person"></i> Name</th>
                            <th><i class="bi bi-envelope"></i> Email</th>
                            <th><i class="bi bi-card-heading"></i> CNIC</th>
                            <th class="text-center"><i class="bi bi-book"></i> Education</th>
                            <th class="text-center"><i class="bi bi-send"></i> Applications</th>
                            <th class="text-center"><i class="bi bi-calendar"></i> Joined</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($student['name']) ?></strong>
                            </td>
                            <td>
                                <small><?= htmlspecialchars($student['email']) ?></small>
                            </td>
                            <td>
                                <small><?= htmlspecialchars($student['cnic']) ?></small>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">
                                    <?= $student['edu_count'] ?> record<?= $student['edu_count'] != 1 ? 's' : '' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">
                                    <?= $student['app_count'] ?> application<?= $student['app_count'] != 1 ? 's' : '' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <small class="text-muted"><?= date('M d, Y', strtotime($student['created_at'])) ?></small>
                            </td>
                            <td class="text-end">
                                <a href="admin_edit_student.php?id=<?= $student['id'] ?>" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="?delete=<?= $student['id'] ?>&csrf_token=<?= htmlspecialchars($_SESSION['csrf_token']) ?>" 
                                   class="btn btn-sm btn-danger" title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this student? This action cannot be undone.')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-4">
        <a href="scholarships.php" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

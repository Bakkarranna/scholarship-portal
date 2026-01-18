<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<nav class="navbar navbar-expand-lg navbar-light" style="background: white; border-bottom: 1px solid #e0e0e0;">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="scholarships.php" style="color: #333; font-weight: 600;">
            <img src="https://www.freelogovectors.net/wp-content/uploads/2022/03/uaf-logo-university-of-agriculture_freelogovectors.net_.png" 
                 alt="UAF Logo" style="height: 45px; margin-right: 12px;">
            Scholarship Portal
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="scholarships.php" style="color: #333;">
                        <i class="bi bi-bookmark"></i> Scholarships
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="search.php" style="color: #333;">
                        <i class="bi bi-search"></i> Search
                    </a>
                </li>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="admin_add_scholarship.php" style="color: #333;">
                        <i class="bi bi-plus-circle"></i> Add Scholarship
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_edit_scholarship.php" style="color: #333;">
                        <i class="bi bi-pencil"></i> Manage Scholarships
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_manage_students.php" style="color: #333;">
                        <i class="bi bi-people"></i> Manage Students
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link" href="profile.php" style="color: #333;">
                        <i class="bi bi-file-person"></i> Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php" style="color: #333;">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .navbar-brand {
        font-weight: 600;
        font-size: 1.2rem;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

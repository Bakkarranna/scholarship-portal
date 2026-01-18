<?php 
include 'config.php'; 
include 'navbar.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Scholarships - Scholarship Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .search-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .search-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .search-hero {
            background: white;
            padding: 40px 0;
            color: #333;
            margin-bottom: 40px;
            border-bottom: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="search-hero">
        <h2 class="mb-3"><i class="bi bi-search"></i> Search Scholarships</h2>
        <p class="lead">Find scholarships that match your qualifications</p>
    </div>

    <div class="row mb-4">
        <div class="col-lg-8 offset-lg-2">
            <form method="GET" class="d-flex gap-2">
                <input class="form-control form-control-lg" name="keyword" 
                       placeholder="Search by name, country, or degree..." 
                       value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <?php
        $keyword = $_GET['keyword'] ?? '';
        $results = [];
        
        if (!empty($keyword)) {
            // Use prepared statement to prevent SQL injection
            $search_term = '%' . $keyword . '%';
            $stmt = $conn->prepare("SELECT id, name, institute, country, degree_required, min_percentage, benefits 
                                    FROM scholarships 
                                    WHERE name LIKE ? OR country LIKE ? OR degree_required LIKE ? 
                                    LIMIT 12");
            $stmt->bind_param('sss', $search_term, $search_term, $search_term);
            $stmt->execute();
            $result = $stmt->get_result();
            $results = $result->fetch_all(MYSQLI_ASSOC);
        }
        
        if (!empty($keyword)):
            if (empty($results)):
        ?>
                <div class="col-12">
                    <div class="alert alert-info" role="alert">
                        <i class="bi bi-info-circle"></i> No scholarships found matching "<strong><?= htmlspecialchars($keyword) ?></strong>". 
                        Try a different search term.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($results as $row): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card search-card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title text-primary">
                                <i class="bi bi-award"></i> <?= htmlspecialchars($row['name']) ?>
                            </h5>
                            <p class="card-text text-muted small mb-2">
                                <i class="bi bi-building"></i> <?= htmlspecialchars($row['institute']) ?>
                            </p>
                            <hr>
                            <p class="card-text">
                                <strong>Country:</strong> <?= htmlspecialchars($row['country']) ?><br>
                                <strong>Degree:</strong> <?= htmlspecialchars($row['degree_required']) ?><br>
                                <strong>Min. Percentage:</strong> <?= htmlspecialchars($row['min_percentage']) ?>%
                            </p>
                            <p class="card-text small text-secondary">
                                <strong>Benefits:</strong><br>
                                <?= htmlspecialchars(substr($row['benefits'], 0, 100)) ?>...
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="scholarship_details.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <div class="alert alert-secondary" role="alert">
                    <i class="bi bi-search"></i> Start searching above to find scholarships that match your profile
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

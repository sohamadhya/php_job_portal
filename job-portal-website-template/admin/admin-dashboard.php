<?php
include 'admin-session.php';
require '../dbCon/connection.php';

// Fetch all active categories
$cat_stmt = $pdo->query("SELECT * FROM category WHERE status = 'active'");
$categories = $cat_stmt->fetchAll();

// Get admin username from session
$adminUsername = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 70px; /* Space for fixed navbar */
        }
        .job-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.08);
            height: 100%;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="admin-dashboard.php">Job Portal Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="admin-dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="add-category.php">Add Category</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view-jobs.php">View Jobs</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= htmlspecialchars($adminUsername) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="admin-logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <!-- Top Header Section -->
    <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
            <div class="fs-4 fw-bold text-primary">Admin Dashboard</div>
            <p class="text-muted">Welcome, <strong><?= htmlspecialchars($adminUsername) ?></strong>!</p>
        </div>
        <div class="text-end">
            <a href="add-category.php" class="btn btn-outline-secondary btn-sm mt-2">+ Add Job Category</a>
        </div>
    </div>

    <!-- Job Categories Section -->
    <h4 class="mb-4 text-secondary">Job Categories</h4>

    <div class="row g-4">
        <?php foreach ($categories as $cat): ?>
            <?php
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM job WHERE category_id = ?");
            $stmt->execute([$cat['id']]);
            $job_count = $stmt->fetchColumn();
            ?>
            <div class="col-md-4">
                <div class="job-card d-flex flex-column justify-content-between h-100">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="mb-0"><?= htmlspecialchars($cat['category_name']) ?></h5>
                            <span class="badge bg-primary"><?= $job_count ?> Jobs</span>
                        </div>
                        <a href="view-jobs.php?category_id=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-info">View Job Openings</a>
                    </div>
                    <div class="text-end mt-4">
                        <a href="add-job.php?category_id=<?= $cat['id'] ?>" class="btn btn-warning btn-sm">+ Add Job</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

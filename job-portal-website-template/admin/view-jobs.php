<?php
include 'admin-session.php';
require '../dbCon/connection.php';

// Validate and fetch category ID from URL
$category_id = $_GET['category_id'] ?? null;
if (!$category_id) {
    die("Category ID not provided.");
}

// Fetch category info
$cat_stmt = $pdo->prepare("SELECT * FROM category WHERE id = ?");
$cat_stmt->execute([$category_id]);
$category = $cat_stmt->fetch();

if (!$category) {
    die("Category not found.");
}

// Fetch jobs under this category
$job_stmt = $pdo->prepare("SELECT * FROM job WHERE category_id = ?");
$job_stmt->execute([$category_id]);
$jobs = $job_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Listings - <?= htmlspecialchars($category['category_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .job-box {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .job-info {
            flex-grow: 1;
        }
        .job-actions {
            flex-shrink: 0;
            margin-left: 20px;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h3 class="mb-4 text-primary">Jobs in "<?= htmlspecialchars($category['category_name']) ?>"</h3>

    <?php if (count($jobs) > 0): ?>
        <?php foreach ($jobs as $job): ?>
            <div class="job-box">
                <div class="job-info">
                    <h5 class="mb-1"><?= htmlspecialchars($job['title']) ?></h5>
                    <p class="mb-1 text-muted">Company: <?= htmlspecialchars($job['responsibility']) ?></p>
                    <p class="mb-0 text-muted">Salary: <?= htmlspecialchars($job['salary']) ?></p>
                </div>
                <div class="job-actions text-end">
                    <a href="job-detail.php?id=<?= $job['id'] ?>" class="btn btn-outline-primary btn-sm">Display job details</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-warning">No job openings found in this category.</div>
    <?php endif; ?>

    <a href="admin-dashboard.php" class="btn btn-secondary mt-4">← Back to Dashboard</a>
</div>
</body>
</html>

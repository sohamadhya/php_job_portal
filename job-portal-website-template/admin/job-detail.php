<?php
include 'admin-session.php';
require '../dbCon/connection.php';

// Get job ID from URL
$job_id = $_GET['id'] ?? null;
if (!$job_id) {
    die("Job ID not provided.");
}

// Fetch job details
$stmt = $pdo->prepare("SELECT j.*, c.category_name FROM job j JOIN category c ON j.category_id = c.id WHERE j.id = ?");
$stmt->execute([$job_id]);
$job = $stmt->fetch();

if (!$job) {
    die("Job not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($job['title']) ?> - Job Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }
        .card-header {
            background-color: #007bff;
            color: white;
        }
        .label {
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><?= htmlspecialchars($job['title']) ?> - <?= htmlspecialchars($job['category_name']) ?></h4>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <span class="label">Location:</span> <?= htmlspecialchars($job['city']) ?>
            </div>
            <div class="mb-3">
                <span class="label">Job Type:</span> <?= htmlspecialchars($job['job_type']) ?>
            </div>
            <div class="mb-3">
                <span class="label">Salary:</span> <?= htmlspecialchars($job['salary']) ?>
            </div>
            <div class="mb-3">
                <span class="label">Vacancy:</span> <?= htmlspecialchars($job['vacancy']) ?>
            </div>
            <div class="mb-3">
                <span class="label">Posted On:</span> <?= htmlspecialchars($job['post_date']) ?>
            </div>
            <div class="mb-3">
                <span class="label">Job Description:</span>
                <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
            </div>
            <div class="mb-3">
                <span class="label">Responsibilities:</span>
                <p><?= nl2br(htmlspecialchars($job['responsibility'])) ?></p>
            </div>
            <?php if (!empty($job['image'])): ?>
                <div class="mb-3">
                    <span class="label">Image:</span><br>
                    <img src="../uploads/<?= htmlspecialchars($job['image']) ?>" alt="Job Image" class="img-fluid rounded" style="max-width: 300px;">
                </div>
            <?php endif; ?>
        </div>
        <div class="card-footer text-end">
            <a href="edit-job.php?id=<?= $job['id'] ?>" class="btn btn-success">Edit Job</a>
            <a href="delete-job.php?id=<?= $job['id'] ?>" onclick="return confirm('Are you sure you want to delete this job?')" class="btn btn-danger">Delete Job</a>
        </div>
    </div>

    <div class="mt-4">
        <a href="admin-dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>

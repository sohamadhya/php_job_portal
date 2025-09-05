<?php
//session_start();
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
include 'layouts/navbar.php';
require 'dbCon/connection.php';

// Fetch all jobs
$category_id = isset($_GET['category_id']) && is_numeric($_GET['category_id']) ? intval($_GET['category_id']) : null;

// Prepare query
if ($category_id) {
    $stmt = $pdo->prepare("SELECT job.*, category.category_name 
                           FROM job 
                           LEFT JOIN category ON job.category_id = category.id 
                           WHERE job.category_id = ?");
    $stmt->execute([$category_id]);
} else {
    $stmt = $pdo->query("SELECT job.*, category.category_name 
                         FROM job 
                         LEFT JOIN category ON job.category_id = category.id");
}

$jobs = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<?php
       include('./layouts/head.php')
       ?>
<body>
<div class="container my-5">
    <h2 class="mb-4 text-center text-primary">Browse Available Jobs</h2>

    <?php if ($jobs): ?>
        <?php foreach ($jobs as $job): ?>
            <div class="job-box">
                <div class="row align-items-center">
                    <div class="col-md-9">
                        <h5 class="mb-1"><?= htmlspecialchars($job['title']) ?></h5>
                        <p class="mb-1 text-muted"><?= htmlspecialchars($job['category_name']) ?> | <?= htmlspecialchars($job['city']) ?> | <?= htmlspecialchars($job['job_type']) ?></p>
                        <p class="mb-1"><strong>Salary:</strong> <?= htmlspecialchars($job['salary']) ?></p>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="job-detail.php?id=<?= $job['id'] ?>" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted text-center">No jobs found.</p>
    <?php endif; ?>
</div>

<?php include 'layouts/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

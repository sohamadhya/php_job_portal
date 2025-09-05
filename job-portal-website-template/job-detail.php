<?php
//session_start();
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
include('./layouts/head.php');
include('./layouts/navbar.php');
include('./dbCon/connection.php'); // database connection

// Get job ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h2>Invalid Job ID</h2>";
    exit();
}

$job_id = intval($_GET['id']);

// Fetch job from database
$stmt = $pdo->prepare("SELECT job.*, category_name AS category_name 
                       FROM job 
                       LEFT JOIN category ON job.category_id = category.id 
                       WHERE job.id = ?");
$stmt->execute([$job_id]);
$job = $stmt->fetch();

if (!$job) {
    echo "<h2>Job not found</h2>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<?php
       include('./layouts/head.php')
       ?>
<body>

<!-- Header -->
<div class="container-xxl py-5 bg-dark page-header mb-5">
    <div class="container my-5 pt-5 pb-4">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Job Detail</h1>
    </div>
</div>

<!-- Job Detail -->
<div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="row gy-5 gx-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-5">
                    <img class="flex-shrink-0 img-fluid border rounded" src="img/com-logo-2.jpg" alt="" style="width: 80px; height: 80px;">
                    <div class="text-start ps-4">
                        <h3 class="mb-3"><?php echo htmlspecialchars($job['title']); ?></h3>
                        <span class="text-truncate me-3"><i class="fa fa-map-marker-alt text-primary me-2"></i><?php echo htmlspecialchars($job['city']); ?></span>
                        <span class="text-truncate me-3"><i class="far fa-clock text-primary me-2"></i><?php echo htmlspecialchars($job['job_type']); ?></span>
                        <span class="text-truncate me-0"><i class="far fa-money-bill-alt text-primary me-2"></i><?php echo htmlspecialchars($job['salary']); ?></span>
                    </div>
                </div>

                <div class="mb-5">
                    <h4 class="mb-3">Job description</h4>
                    <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
                </div>
                <div class="mb-5">
                    <h4 class="mb-3">Responsibility</h4>
                    <p><?php echo nl2br(htmlspecialchars($job['responsibility'])); ?></p>
                </div>

                <!-- Apply Now Button -->
                <div class="text-center mt-5">
                    <a href="apply-job.php?id=<?php echo $job['id']; ?>" class="btn btn-primary btn-lg px-5">
                        Apply Now <i class="fa fa-paper-plane ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-light rounded p-5 mb-4 wow slideInUp" data-wow-delay="0.1s">
                    <h4 class="mb-4">Job Summary</h4>
                    <p><i class="fa fa-angle-right text-primary me-2"></i>Published On: <?php echo date("d M, Y", strtotime($job['post_date'])); ?></p>
                    <p><i class="fa fa-angle-right text-primary me-2"></i>Vacancy: <?php echo $job['vacancy']; ?></p>
                    <p><i class="fa fa-angle-right text-primary me-2"></i>Job Nature: <?php echo htmlspecialchars($job['job_type']); ?></p>
                    <p><i class="fa fa-angle-right text-primary me-2"></i>Salary: <?php echo htmlspecialchars($job['salary']); ?></p>
                    <p><i class="fa fa-angle-right text-primary me-2"></i>Location: <?php echo htmlspecialchars($job['city']); ?></p>
                    <p class="m-0"><i class="fa fa-angle-right text-primary me-2"></i>Deadline: <?php echo date("d M, Y", strtotime($job['post_date'])); ?></p>
                </div>
                <div class="bg-light rounded p-5 wow slideInUp" data-wow-delay="0.1s">
                    <h4 class="mb-4">Category</h4>
                    <p class="m-0"><?php echo htmlspecialchars($job['category_name']); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('./layouts/footer.php'); ?>

<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>

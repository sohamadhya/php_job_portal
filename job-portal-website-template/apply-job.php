<?php
include('./layouts/head.php');
include('./layouts/navbar.php');
include('./dbCon/connection.php');

// Check job ID from query string
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h2 class='text-center text-danger mt-5'>Invalid Job ID</h2>";
    exit();
}

$job_id = intval($_GET['id']);
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);

    // File upload
    $resume_path = '';
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = basename($_FILES["resume"]["name"]);
        $target_file = $upload_dir . time() . "_" . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed = ['pdf', 'doc', 'docx'];
        if (in_array($file_type, $allowed)) {
            if (move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file)) {
                $resume_path = $target_file;
            } else {
                $error = "Failed to upload resume.";
            }
        } else {
            $error = "Only PDF, DOC, DOCX files are allowed.";
        }
    } else {
        $error = "Please upload your resume.";
    }

    // If no errors, you can store the application or send email here
    if (empty($error)) {
        // You can also insert into a `job_applications` table if you have one
        $success = "Application submitted successfully!";
    }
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
        <h1 class="display-3 text-white mb-3">Apply for Job</h1>
    </div>
</div>

<!-- Form Section -->
<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card shadow p-4">
                <h4 class="mb-4">Application Form</h4>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Upload Resume (PDF, DOC, DOCX)</label>
                        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit Application</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('./layouts/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

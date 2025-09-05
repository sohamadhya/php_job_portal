<?php
include 'admin-session.php';
require '../dbCon/connection.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Job ID is missing.");
}

$job_id = $_GET['id'];

// Fetch job details
$stmt = $pdo->prepare("SELECT * FROM job WHERE id = ?");
$stmt->execute([$job_id]);
$job = $stmt->fetch();

if (!$job) {
    die("Job not found.");
}

// Fetch categories
$cat_stmt = $pdo->query("SELECT * FROM category WHERE status = 'active'");
$categories = $cat_stmt->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $city = $_POST['city'];
    $job_type = $_POST['job_type'];
    $salary = $_POST['salary'];
    $description = $_POST['description'];
    $responsibility = $_POST['responsibility'];
    $vacancy = $_POST['vacancy'];
    $category_id = $_POST['category_id'];

    // Optional: Handle image update
    $image = $job['image']; // default
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $imageName);
        $image = $imageName;
    }

    $stmt = $pdo->prepare("UPDATE job SET title=?, image=?, city=?, job_type=?, salary=?, description=?, responsibility=?, vacancy=?, category_id=? WHERE id=?");
    $stmt->execute([$title, $image, $city, $job_type, $salary, $description, $responsibility, $vacancy, $category_id, $job_id]);

    header("Location: admin-dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2 class="mb-4 text-center text-primary">Edit Job Posting</h2>
    <form method="POST" enctype="multipart/form-data" class="bg-light p-4 rounded shadow">

        <div class="mb-3">
            <label>Job Title</label>
            <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($job['title']) ?>">
        </div>

        <div class="mb-3">
            <label>City</label>
            <input type="text" name="city" class="form-control" required value="<?= htmlspecialchars($job['city']) ?>">
        </div>

        <div class="mb-3">
            <label>Job Type</label>
            <input type="text" name="job_type" class="form-control" required value="<?= htmlspecialchars($job['job_type']) ?>">
        </div>

        <div class="mb-3">
            <label>Salary</label>
            <input type="text" name="salary" class="form-control" required value="<?= htmlspecialchars($job['salary']) ?>">
        </div>

        <div class="mb-3">
            <label>Vacancy</label>
            <input type="number" name="vacancy" class="form-control" required value="<?= htmlspecialchars($job['vacancy']) ?>">
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $job['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Job Image (optional)</label><br>
            <?php if ($job['image']): ?>
                <img src="../uploads/<?= htmlspecialchars($job['image']) ?>" alt="Job Image" width="150" class="mb-2"><br>
            <?php endif; ?>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required rows="4"><?= htmlspecialchars($job['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label>Responsibilities</label>
            <textarea name="responsibility" class="form-control" required rows="4"><?= htmlspecialchars($job['responsibility']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-success">Update Job</button>
        <a href="admin-dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>

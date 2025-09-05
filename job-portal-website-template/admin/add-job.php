<?php
include 'admin-session.php';
require '../dbCon/connection.php';
$category_id = $_GET['category_id'] ?? '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $city = trim($_POST['city']);
    $job_type = $_POST['job_type'];
    $salary = $_POST['salary'];
    $description = $_POST['description'];
    $responsibility = $_POST['responsibility'];
    $vacancy = $_POST['vacancy'];
    $category = $_POST['category'];
    $post_date = date('Y-m-d');

    // Handle image
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $img_name = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $img_name);
        $image = $img_name;
    }

    if ($title && $category) {
        $stmt = $pdo->prepare("INSERT INTO job (title, image, city, job_type, salary, description, responsibility, post_date, vacancy, category_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $image, $city, $job_type, $salary, $description, $responsibility, $post_date, $vacancy, $category]);
        header("Location: admin-dashboard.php");
        exit;
    } else {
        $message = "Title and category are required.";
    }
}

$categories = $pdo->query("SELECT * FROM category WHERE status = 'active'")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Add New Job</h3>
    <?php if ($message): ?><div class="alert alert-danger"><?= $message ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3"><label>Title</label><input type="text" name="title" class="form-control" required></div>
        <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
        <div class="mb-3"><label>City</label><input type="text" name="city" class="form-control"></div>
        <div class="mb-3"><label>Job Type</label><input type="text" name="job_type" class="form-control"></div>
        <div class="mb-3"><label>Salary</label><input type="text" name="salary" class="form-control"></div>
        <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
        <div class="mb-3"><label>Responsibility</label><textarea name="responsibility" class="form-control"></textarea></div>
        <div class="mb-3"><label>Vacancy</label><input type="number" name="vacancy" class="form-control"></div>
        <div class="mb-3">
           <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $category_id ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-primary">Add Job</button>
        <a href="admin-dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>

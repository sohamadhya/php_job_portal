<?php
session_start();
require '../dbCon/connection.php';

// Get input
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Sanitize input
$email = trim($email);

// Fetch admin by email
$sql = "SELECT id, email, password,name FROM users WHERE email = :email LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['email' => $email]);

$admin = $stmt->fetch();

if ($admin && password_verify($password, $admin['password'])) {
    // Login success: set session
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['admin_name'] = $admin['name'];
    

    header("Location: admin-dashboard.php");
    exit;
} else {
    // Invalid login
    header("Location: admin-login.php?error=Invalid email or password");
    exit;
}

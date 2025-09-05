<?php
session_start();
require 'dbCon/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        header("Location: login.php?error=Please enter email and password");
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Credentials are correct
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ];
            header("Location: index.php");
            exit;
        } else {
            header("Location: login.php?error=Invalid email or password");
            exit;
        }

    } catch (PDOException $e) {
        header("Location: login.php?error=Something went wrong. Try again.");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}

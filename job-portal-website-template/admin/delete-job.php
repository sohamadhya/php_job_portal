<?php
include 'admin-session.php';
require '../dbCon/connection.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM job WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: admin-dashboard.php");
exit;

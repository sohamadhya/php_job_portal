<?php
session_start();
session_unset();
session_destroy();
header("Location: admin-login.php?error=You have been logged out");
exit;
?>
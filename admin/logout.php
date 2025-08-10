<?php
// Start session
session_start();

// Unset session variable and delete cookie
unset($_SESSION['admin_username']);
setcookie('admin_username', '', time() - 3600, "/"); // delete cookie

// Destroy session
session_destroy();

// Redirect to login page
header("Location: admin_login.php");
exit();
?>
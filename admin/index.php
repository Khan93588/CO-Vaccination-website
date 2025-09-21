<?php
session_start();

// Check if admin is logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit();
} else {
    header("Location: admin_login.php");
    exit();
}
?>

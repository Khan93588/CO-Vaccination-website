<?php
session_start();

// Check if admin is logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: hospital_dashboard.php");
    exit();
} else {
    header("Location: hospital_login.php");
    exit();
}
?>

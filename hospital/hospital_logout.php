<?php
session_start();

// Destroy the session to log out the hospital
session_unset();
session_destroy();

// Redirect to the login page
header("Location: hospital_login.php");
exit();
?>

<?php
$host = "localhost"; // Server Name
$user = "root"; // MySQL Username
$pass = ""; // MySQL Password
$dbname = "covid"; // Database Name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>

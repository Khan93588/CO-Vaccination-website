<?php
$host = "localhost";
$user = "root";
$pass = ""; // Add password if needed
$dbname = "covid";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Disable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// Get all table names
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $table = $row[0];
    $conn->query("TRUNCATE TABLE `$table`");
}

// Enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$conn->close();
echo "All tables truncated successfully!";
?>

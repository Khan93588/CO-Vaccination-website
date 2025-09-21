<?php
session_start();
include 'include/db.php';

// Check if Admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $city_name = $_POST['city_name'];

    // Insert City data into the database
    $sql = "INSERT INTO City (city_name)
            VALUES ('$city_name')";

    if ($conn->query($sql) === TRUE) {
        echo "City Added Successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add City</title>
</head>
<body>
    <h2>Add New City</h2>
    <form action="" method="POST">
        City Name: <input type="text" name="city_name" required><br>
        <input type="submit" name="submit" value="Add City">
    </form>
</body>
</html>

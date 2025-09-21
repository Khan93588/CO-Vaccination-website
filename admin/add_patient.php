<?php
session_start();
include 'include/db.php';

// Check if Admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Check if form is submitted
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encrypt password
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city_id = $_POST['city_id'];
    $hospital_id = $_POST['hospital_id']; // Hospital where the patient is assigned
    $role = 'Patient'; // This is fixed for patient registration

    // Insert new patient into Users table
    $sql = "INSERT INTO Users (name, email, password, phone, role, address, city_id, hospital_id)
            VALUES ('$name', '$email', '$password', '$phone', '$role', '$address', '$city_id', '$hospital_id')";

    if ($conn->query($sql) === TRUE) {
        echo "New patient registered successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register New Patient</title>
</head>
<body>
    <h2>Register New Patient</h2>
    
    <form action="add_patient.php" method="POST">
        <!-- Patient Name -->
        <label for="name">Name:</label>
        <input type="text" name="name" required><br>
        
        <!-- Patient Email -->
        <label for="email">Email:</label>
        <input type="email" name="email" required><br>

        <!-- Patient Password -->
        <label for="password">Password:</label>
        <input type="password" name="password" required><br>

        <!-- Patient Phone -->
        <label for="phone">Phone:</label>
        <input type="text" name="phone" required><br>

        <!-- Patient Address -->
        <label for="address">Address:</label>
        <textarea name="address"></textarea><br>

        <!-- Patient City -->
        <label for="city_id">City:</label>
        <select name="city_id" required>
            <?php
            // Fetch cities from database
            $cityResult = $conn->query("SELECT city_id, city_name FROM City");
            while ($cityRow = $cityResult->fetch_assoc()) {
                echo "<option value='" . $cityRow['city_id'] . "'>" . $cityRow['city_name'] . "</option>";
            }
            ?>
        </select><br>

        <!-- Assign Hospital -->
        <label for="hospital_id">Assign Hospital:</label>
        <select name="hospital_id" required>
            <?php
            // Fetch hospitals that are approved
            $hospitalResult = $conn->query("SELECT hospital_id, name FROM Hospitals WHERE approved = 'Yes'");
            while ($hospitalRow = $hospitalResult->fetch_assoc()) {
                echo "<option value='" . $hospitalRow['hospital_id'] . "'>" . $hospitalRow['name'] . "</option>";
            }
            ?>
        </select><br>

        <!-- Submit Button -->
        <input type="submit" name="submit" value="Register Patient">
    </form>
</body>
</html>

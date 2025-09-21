<?php
session_start();
include 'include/db.php';

// Ensure only the admin user has access
if ($_SESSION['role'] !== 'Admin') {
    header("Location: login.php"); // Redirect to login if not an admin
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $contact = $_POST['contact'];
    $city_id = $_POST['city_id'];
    
    // Insert hospital into users table with role 'Hospital'
    $query_user = "INSERT INTO users (name, email, password, phone, role, city_id) VALUES (?, ?, ?, ?, 'Hospital', ?)";
    $stmt_user = $conn->prepare($query_user);
    $stmt_user->bind_param("ssssi", $name, $email, $password, $phone, $city_id);
    $stmt_user->execute();
    $user_id = $stmt_user->insert_id;
    
    // Insert hospital details into the hospitals table
    $query_hospital = "INSERT INTO hospitals (name, location, contact, city_id) VALUES (?, ?, ?, ?)";
    $stmt_hospital = $conn->prepare($query_hospital);
    $stmt_hospital->bind_param("sssi", $name, $location, $contact, $city_id);
    $stmt_hospital->execute();
    $hospital_id = $stmt_hospital->insert_id;
    
    // Update users table with hospital_id for the user
    $query_update_user = "UPDATE users SET hospital_id = ? WHERE user_id = ?";
    $stmt_update_user = $conn->prepare($query_update_user);
    $stmt_update_user->bind_param("ii", $hospital_id, $user_id);
    $stmt_update_user->execute();
    
    echo "Hospital registration successful.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Registration</title>
</head>
<body>

<h2>Hospital Registration</h2>

<!-- Hospital registration form -->
<form method="POST" action="hospital_register.php">
    <input type="text" name="name" placeholder="Hospital Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="text" name="location" placeholder="Location" required>
    <input type="text" name="contact" placeholder="Contact" required>

    <!-- City dropdown populated dynamically -->
    <select name="city_id" required>
        <option value="">Select City</option>
        <?php
        // Fetch cities from the database
        $query_cities = "SELECT city_id, city_name FROM cities ORDER BY city_name";
        $stmt_cities = $conn->prepare($query_cities);
        $stmt_cities->execute();
        $result_cities = $stmt_cities->get_result();

        // Populate city dropdown
        while ($row = $result_cities->fetch_assoc()) {
            echo "<option value='" . $row['city_id'] . "'>" . $row['city_name'] . "</option>";
        }
        ?>
    </select>
    
    <button type="submit">Register</button>
</form>

</body>
</html>

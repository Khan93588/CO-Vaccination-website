<?php
session_start();
include 'include/db.php';

// Check if Admin is logged in
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin_login.php");
//     exit();
// }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $city_id = $_POST['city_id'];
    $approved = "Yes"; // By default, all hospitals are approved

    // Step 1: Insert Hospital Data
    $stmt = $conn->prepare("INSERT INTO hospitals (name, location, contact, approved, city_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $name, $location, $contact, $approved, $city_id);

    if ($stmt->execute()) {
        $hospital_id = $stmt->insert_id; // Get the newly inserted hospital ID
        $stmt->close();

        // Step 2: Insert User Data
        $role = 'Hospital';
        $stmt_user = $conn->prepare("INSERT INTO users (name, email, password, phone, role, hospital_id, city_id, approved) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt_user->bind_param("sssssiis", $name, $email, $password, $phone, $role, $hospital_id, $city_id, $approved);

        if ($stmt_user->execute()) {
            echo "<p class='success'>Hospital and user added successfully!</p>";
        } else {
            echo "<p class='error'>Error creating user: " . $conn->error . "</p>";
        }
        $stmt_user->close();
    } else {
        echo "<p class='error'>Error adding hospital: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Hospital</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            margin-top: 10px;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            max-width: 100%;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select {
            margin-bottom: 16px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .error {
            color: #e74c3c;
            font-size: 16px;
            text-align: center;
        }

        .success {
            color: #2ecc71;
            font-size: 16px;
            text-align: center;
        }

        select {
            cursor: pointer;
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="form-container" style="margin-top: 150px;">
        <h2>Add New Hospital</h2>
        <form action="add_hospital.php" method="POST">
            <label for="name">Hospital Name:</label> 
            <input type="text" name="name" required>

            <label for="location">Location:</label>
            <input type="text" name="location" required>

            <label for="contact">Contact Number:</label>
            <input type="text" name="contact" required>

            <label for="email">Hospital Email:</label>
            <input type="email" name="email" required>

            <label for="phone">Hospital Phone Number:</label>
            <input type="text" name="phone" required>

            <label for="password">Password:</label>
            <input type="password" name="password" required>

            <label for="city_id">City:</label> 
            <select name="city_id" required>
                <option value="">Choose City</option>
                <?php
                // Fetch cities from the City table
                $result = $conn->query("SELECT city_id, city_name FROM city");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['city_id'] . "'>" . $row['city_name'] . "</option>";
                }
                ?>
            </select>

            <input type="submit" name="submit" value="Add Hospital">
        </form>

        <div class="form-footer">
            <p>Hospital registration is approved by default.</p>
        </div>
    </div>

</body>
</html>

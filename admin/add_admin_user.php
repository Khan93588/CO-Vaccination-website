<?php include 'include/db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Admin User</title>
</head>
<body>
    <h2>Add Admin User</h2>
    <form action=" " method="POST">
        Name: <input type="text" name="name" required><br>
        Email: <input type="email" name="email" required><br>
        Password: <input type="password" name="password" required><br>
        Phone: <input type="text" name="phone"><br>
        Address: <textarea name="address"></textarea><br>
        <input type="submit" name="submit" value="Add Admin">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt Password
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $role = "Admin"; // Set as Admin

        // Check if email already exists
        $checkEmail = "SELECT * FROM Users WHERE email = '$email'";
        $result = $conn->query($checkEmail);

        if ($result->num_rows > 0) {
            echo "Error: Email already exists!";
        } else {
            // Insert Admin User
            $sql = "INSERT INTO Users (name, email, password, phone, role, address) 
                    VALUES ('$name', '$email', '$password', '$phone', '$role', '$address')";

            if ($conn->query($sql) === TRUE) {
                echo "Admin User Added Successfully!";
            } else {
                echo "Error: " . $conn->error;
            }
        }
    }
    ?>
</body>
</html>

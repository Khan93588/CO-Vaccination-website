<?php
include 'include/db.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city_id = $_POST['city_id'];
    $hospital_id = $_POST['hospital_id'];

    $sql = "INSERT INTO Users (name, email, password, phone, role, address, city_id, hospital_id)
            VALUES ('$name', '$email', '$password', '$phone', 'Patient', '$address', '$city_id', '$hospital_id')";
    
    if($conn->query($sql) === TRUE){
        echo "Patient registered successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    Phone: <input type="text" name="phone" required><br>
    Address: <input type="text" name="address" required><br>

    City:
    <select name="city_id">
        <?php
        $cities = $conn->query("SELECT city_id, city_name FROM City");
        while($row = $cities->fetch_assoc()) {
            echo "<option value='".$row['city_id']."'>".$row['city_name']."</option>";
        }
        ?>
    </select><br>

    Select Hospital:
    <select name="hospital_id">
        <?php
        $hospitals = $conn->query("SELECT hospital_id, name FROM Hospitals WHERE approved = 'Yes'");
        while($row = $hospitals->fetch_assoc()) {
            echo "<option value='".$row['hospital_id']."'>".$row['name']."</option>";
        }
        ?>
    </select><br>

    <input type="submit" name="register" value="Register">
</form>

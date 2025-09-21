<?php
include 'include/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "Please login first!";
    exit();
}

if(isset($_POST['book'])){
    $patient_id = $_SESSION['user_id'];
    $hospital_id = $_POST['hospital_id'];
    $appointment_date = $_POST['appointment_date'];
    $type = 'Vaccination';

    $sql = "INSERT INTO Appointments (patient_id, hospital_id, appointment_date, type, status)
            VALUES ('$patient_id', '$hospital_id', '$appointment_date', '$type', 'Pending')";
    
    if($conn->query($sql) === TRUE){
        echo "Appointment booked! Wait for approval.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="POST">
    Select Hospital:
    <select name="hospital_id">
        <?php
        $hospitals = $conn->query("SELECT hospital_id, name FROM Hospitals WHERE approved = 'Yes'");
        while($row = $hospitals->fetch_assoc()) {
            echo "<option value='".$row['hospital_id']."'>".$row['name']."</option>";
        }
        ?>
    </select><br>

    Appointment Date: <input type="date" name="appointment_date" required><br>

    <input type="submit" name="book" value="Book Appointment">
</form>

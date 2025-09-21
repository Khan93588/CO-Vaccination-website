<?php
include 'include/db.php';

if(isset($_GET['approve'])){
    $appointment_id = $_GET['approve'];
    $sql = "UPDATE Appointments SET status='Approved' WHERE appointment_id='$appointment_id'";
    $conn->query($sql);
}

$appointments = $conn->query("SELECT * FROM Appointments WHERE status='Pending'");

while($row = $appointments->fetch_assoc()) {
    echo "Appointment ID: " . $row['appointment_id'] . " - " . $row['appointment_date'];
    echo "<a href='approve_appointment.php?approve=".$row['appointment_id']."'> Approve</a><br>";
}
?>

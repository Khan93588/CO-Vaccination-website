<?php
include 'include/db.php';

if(isset($_POST['administer'])){
    $patient_id = $_POST['patient_id'];
    $hospital_id = $_POST['hospital_id'];
    $vaccine_id = $_POST['vaccine_id'];
    $dose_date = date('Y-m-d');
    $dose_number = $_POST['dose_number'];

    // Insert vaccination record
    $sql = "INSERT INTO Vaccination_Records (patient_id, hospital_id, vaccine_id, dose_date, dose_number)
            VALUES ('$patient_id', '$hospital_id', '$vaccine_id', '$dose_date', '$dose_number')";
    
    if($conn->query($sql) === TRUE){
        // Reduce stock
        $conn->query("UPDATE Vaccine_Data SET stock = stock - 1 WHERE hospital_id='$hospital_id' AND vaccine_id='$vaccine_id'");
        echo "Vaccination recorded!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="POST">
    Patient ID: <input type="number" name="patient_id" required><br>
    Hospital ID: <input type="number" name="hospital_id" required><br>
    Vaccine ID: <input type="number" name="vaccine_id" required><br>
    Dose Number: <input type="number" name="dose_number" required><br>

    <input type="submit" name="administer" value="Administer Vaccine">
</form>

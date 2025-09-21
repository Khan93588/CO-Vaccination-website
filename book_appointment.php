<?php
include 'admin/include/db.php'; // Include database connection
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "Please login first!";
    exit();
}

// Handle form submission
if (isset($_POST['book'])) {
    $patient_id = $_SESSION['user_id'];
    $hospital_id = $_POST['hospital_id'];
    $appointment_date = $_POST['appointment_date'];
    $type = 'Vaccination';  // Static type, you can customize it further as needed.

    // SQL query to insert the appointment
    $sql = "INSERT INTO Appointments (patient_id, hospital_id, appointment_date, type, status)
            VALUES ('$patient_id', '$hospital_id', '$appointment_date', '$type', 'Pending')";

    if ($conn->query($sql) === TRUE) {
        echo "<p>Appointment booked! Wait for approval.</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; text-align: center; }
        .container { width: 40%; margin: 50px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 2px 2px 10px gray; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #28a745; color: white; border: none; padding: 10px; cursor: pointer; width: 100%; font-size: 18px; }
        button:hover { background: #218838; }
    </style>
</head>
<body>

<div class="container">
    <h2>Book Your Vaccination Appointment</h2>

    <form method="POST" action="book_appointment.php">
        <!-- Select Hospital Dropdown -->
        <label for="hospital_id">Select Hospital:</label>
        <select name="hospital_id" id="hospital_id" required>
            <option value="">Select a Hospital</option>
            <?php
            $hospitals = $conn->query("SELECT hospital_id, name FROM Hospitals");
            while ($row = $hospitals->fetch_assoc()) {
                echo "<option value='".$row['hospital_id']."'>".$row['name']."</option>";
            }
            ?>
        </select>

        <br>

        <!-- Appointment Date Picker -->
        <label for="appointment_date">Appointment Date:</label>
        <input type="date" name="appointment_date" required><br>

        <!-- Submit Button -->
        <button type="submit" name="book">Book Appointment</button>
    </form>

    <p><a href="user_dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>

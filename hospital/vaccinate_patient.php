<?php
session_start();
include '../admin/include/db.php'; // Database connection

// Ensure hospital is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Hospital') {
    header("Location: hospital_login.php");
    exit();
}

$hospital_id = $_SESSION['hospital_id'];

// Fetch pending vaccination appointments
$query = "SELECT a.appointment_id, u.name AS patient_name, a.appointment_date, a.patient_id 
          FROM appointments a
          JOIN users u ON a.patient_id = u.user_id
          WHERE a.hospital_id = ? AND a.status = 'Pending'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $hospital_id);
$stmt->execute();
$appointments = $stmt->get_result();

// Fetch available vaccines
$query_vaccines = "SELECT v.vaccine_id, v.name, vd.stock 
                   FROM vaccine_data vd
                   JOIN vaccines v ON vd.vaccine_id = v.vaccine_id
                   WHERE vd.hospital_id = ?";
$stmt_vaccines = $conn->prepare($query_vaccines);
$stmt_vaccines->bind_param("i", $hospital_id);
$stmt_vaccines->execute();
$vaccines = $stmt_vaccines->get_result();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $patient_id = $_POST['patient_id'];
    $vaccine_id = $_POST['vaccine_id'];
    $dose_date = $_POST['dose_date'];
    $dose_number = $_POST['dose_number'];

    // Check vaccine stock
    $stock_query = "SELECT stock FROM vaccine_data WHERE hospital_id = ? AND vaccine_id = ?";
    $stmt_stock = $conn->prepare($stock_query);
    $stmt_stock->bind_param("ii", $hospital_id, $vaccine_id);
    $stmt_stock->execute();
    $result_stock = $stmt_stock->get_result();
    $stock_data = $result_stock->fetch_assoc();
    
    if ($stock_data['stock'] > 0) {
        // Insert vaccination record
        $insert_query = "INSERT INTO vaccination_records (appointment_id, patient_id, hospital_id, vaccine_id, dose_date, dose_number) 
                         VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($insert_query);
        $stmt_insert->bind_param("iiiisi", $appointment_id, $patient_id, $hospital_id, $vaccine_id, $dose_date, $dose_number);
        
        if ($stmt_insert->execute()) {
            // Update appointment status to 'Approved'
            $update_query = "UPDATE appointments SET status = 'Approved' WHERE appointment_id = ?";
            $stmt_update = $conn->prepare($update_query);
            $stmt_update->bind_param("i", $appointment_id);
            $stmt_update->execute();

            // Deduct vaccine stock
            $update_stock_query = "UPDATE vaccine_data SET stock = stock - 1 WHERE hospital_id = ? AND vaccine_id = ?";
            $stmt_stock_update = $conn->prepare($update_stock_query);
            $stmt_stock_update->bind_param("ii", $hospital_id, $vaccine_id);
            $stmt_stock_update->execute();

            echo "<script>alert('Vaccination recorded successfully!'); window.location='vaccinate_patient.php';</script>";
        } else {
            echo "<script>alert('Error recording vaccination.');</script>";
        }
    } else {
        echo "<script>alert('Insufficient vaccine stock!');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccinate Patient</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .container { width: 80%; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 2px 2px 10px gray; }
        h2 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #34495E; color: white; }
        form { margin-top: 20px; }
        label { font-weight: bold; }
        select, input { width: 100%; padding: 8px; margin: 5px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #218838; }
    </style>
</head>
<body>

<div class="container">
    <h2>📋 Vaccinate Patient</h2>

    <h3>Pending Appointments</h3>
    <table>
        <tr>
            <th>#</th>
            <th>Patient Name</th>
            <th>Appointment Date</th>
            <th>Action</th>
        </tr>
        <?php if ($appointments->num_rows > 0): ?>
            <?php while ($row = $appointments->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['appointment_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                    <td>
                        <button onclick="fillForm(<?php echo $row['appointment_id']; ?>, '<?php echo $row['patient_name']; ?>', <?php echo $row['patient_id']; ?>)">
                            Vaccinate
                        </button>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" style="text-align:center;">No pending vaccinations.</td></tr>
        <?php endif; ?>
    </table>

    <h3>Record Vaccination</h3>
    <form method="POST">
        <label>Appointment ID:</label>
        <input type="text" id="appointment_id" name="appointment_id" readonly required>

        <label>Patient ID:</label>
        <input type="text" id="patient_id" name="patient_id" readonly required>

        <label>Patient Name:</label>
        <input type="text" id="patient_name" readonly>

        <label>Select Vaccine:</label>
        <select name="vaccine_id" required>
            <option value="">-- Select Vaccine --</option>
            <?php while ($vaccine = $vaccines->fetch_assoc()): ?>
                <option value="<?php echo $vaccine['vaccine_id']; ?>">
                    <?php echo $vaccine['name'] . " (Stock: " . $vaccine['stock'] . ")"; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Vaccination Date:</label>
        <input type="date" name="dose_date" required>

        <label>Dose Number:</label>
        <input type="number" name="dose_number" min="1" required>

        <button type="submit">Submit Vaccination</button>
    </form>
</div>

<script>
function fillForm(appointment_id, patient_name, patient_id) {
    document.getElementById('appointment_id').value = appointment_id;
    document.getElementById('patient_name').value = patient_name;
    document.getElementById('patient_id').value = patient_id;
}
</script>

</body>
</html>

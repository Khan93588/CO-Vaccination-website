<?php
session_start();
include '../admin/include/db.php'; // Include database connection

// Check if the hospital admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Hospital') {
    echo "You must be logged in as a hospital admin to access this page.";
    exit();
}

// Get the logged-in hospital ID
$hospital_id = $_SESSION['hospital_id']; 

// Handle appointment status updates (approve/reject)
if (isset($_POST['update_status'])) {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];

    // Update the status of the appointment (approve/reject)
    $sql = "UPDATE Appointments SET status = ? WHERE appointment_id = ? AND hospital_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $status, $appointment_id, $hospital_id);

    if ($stmt->execute()) {
        echo "<p>Appointment status updated successfully!</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
}

// Fetch all pending appointments for the logged-in hospital
$sql = "SELECT a.appointment_id, a.patient_id, a.appointment_date, a.type, a.status, u.name as patient_name
        FROM Appointments a
        JOIN Users u ON a.patient_id = u.user_id
        WHERE a.hospital_id = ? AND a.status = 'Pending'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $hospital_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Appointment Management</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { width: 80%; margin: 0 auto; background-color: white; padding: 20px; border-radius: 8px; box-shadow: 2px 2px 10px gray; }
        table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background-color: #f2f2f2; }
        button { background-color: #28a745; color: white; padding: 5px 10px; cursor: pointer; border: none; }
        button:hover { background-color: #218838; }
        .reject { background-color: #dc3545; }
        .reject:hover { background-color: #c82333; }
    </style>
</head>
<body>

<div class="container">
    <h2>Manage Pending Appointments</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Appointment ID</th>
                    <th>Patient Name</th>
                    <th>Appointment Date</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['appointment_id']; ?></td>
                        <td><?php echo $row['patient_name']; ?></td>
                        <td><?php echo $row['appointment_date']; ?></td>
                        <td><?php echo $row['type']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <!-- Approve Button -->
                            <form method="POST" action="appointments.php" style="display:inline;">
                                <input type="hidden" name="appointment_id" value="<?php echo $row['appointment_id']; ?>">
                                <input type="hidden" name="status" value="Approved">
                                <button type="submit" name="update_status">Approve</button>
                            </form>
                            
                            <!-- Reject Button -->
                            <form method="POST" action="appointments.php" style="display:inline;">
                                <input type="hidden" name="appointment_id" value="<?php echo $row['appointment_id']; ?>">
                                <input type="hidden" name="status" value="Rejected">
                                <button type="submit" name="update_status" class="reject">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No pending appointments at the moment.</p>
    <?php endif; ?>

</div>

</body>
</html>

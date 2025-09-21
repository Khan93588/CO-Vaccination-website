<?php
session_start();
include 'include/db.php'; // Adjust path as needed

// Check if the user is an admin
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
//     header("Location: admin_login.php");
//     exit();
// }

// Get hospital counts
$query_total_hospitals = "SELECT COUNT(*) AS total FROM hospitals";
$query_unapproved_hospitals = "SELECT COUNT(*) AS unapproved FROM hospitals WHERE approved = 'No'";
$query_approved_hospitals = "SELECT COUNT(*) AS approved FROM hospitals WHERE approved = 'Yes'";

$result_total_hospitals = $conn->query($query_total_hospitals)->fetch_assoc();
$result_unapproved_hospitals = $conn->query($query_unapproved_hospitals)->fetch_assoc();
$result_approved_hospitals = $conn->query($query_approved_hospitals)->fetch_assoc();

// Get user counts
$query_total_users = "SELECT COUNT(*) AS total FROM users";
$query_patients = "SELECT COUNT(*) AS patients FROM users WHERE role = 'Patient'";
$query_hospitals = "SELECT COUNT(*) AS hospitals FROM users WHERE role = 'Hospital'";

$result_total_users = $conn->query($query_total_users)->fetch_assoc();
$result_patients = $conn->query($query_patients)->fetch_assoc();
$result_hospitals = $conn->query($query_hospitals)->fetch_assoc();

// Get vaccine summary
$query_vaccine_stock = "SELECT SUM(stock) AS total_stock FROM vaccine_data";
$result_vaccine_stock = $conn->query($query_vaccine_stock)->fetch_assoc();

// Get appointment stats
$query_pending_appointments = "SELECT COUNT(*) AS pending FROM appointments WHERE status = 'Pending'";
$query_approved_appointments = "SELECT COUNT(*) AS approved FROM appointments WHERE status = 'Approved'";
$query_completed_appointments = "SELECT COUNT(*) AS completed FROM appointments WHERE status = 'Completed'";

$result_pending_appointments = $conn->query($query_pending_appointments)->fetch_assoc();
$result_approved_appointments = $conn->query($query_approved_appointments)->fetch_assoc();
$result_completed_appointments = $conn->query($query_completed_appointments)->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; text-align: center; }
        .container { width: 80%; margin: 20px auto; }
        .card { background: white; padding: 20px; margin: 10px; border-radius: 8px; display: inline-block; width: 30%; box-shadow: 2px 2px 10px gray; }
        .card h3 { margin: 0; color: #333; }
        .card p { font-size: 20px; font-weight: bold; color: #555; }
        .navigation { background: #333; padding: 10px; text-align: center; }
        .navigation a { color: white; padding: 10px 20px; text-decoration: none; font-size: 18px; }
        .navigation a:hover { background: #575757; border-radius: 5px; }
    </style>
</head>
<body>

<div class="navigation">
    <a href="manage_hospitals.php">🏥 Manage Hospitals</a>
    <a href="manage_users.php">👤 Manage Users</a>
    <a href="assign_vaccine.php">💉 Assign Vaccines</a>
    <a href="add_hospital.php">📅 Add Hospital </a>
    <a href="logout.php">🔴 Logout</a>
</div>

<div class="container">
    <h1>Admin Dashboard</h1>

    <div class="card">
        <h3>Total Hospitals</h3>
        <p><?php echo $result_total_hospitals['total']; ?></p>
    </div>
    <div class="card">
        <h3>Approved Hospitals</h3>
        <p><?php echo $result_approved_hospitals['approved']; ?></p>
    </div>
    <div class="card">
        <h3>Unapproved Hospitals</h3>
        <p><?php echo $result_unapproved_hospitals['unapproved']; ?></p>
    </div>

    <div class="card">
        <h3>Total Users</h3>
        <p><?php echo $result_total_users['total']; ?></p>
    </div>
    <div class="card">
        <h3>Patients</h3>
        <p><?php echo $result_patients['patients']; ?></p>
    </div>
    <div class="card">
        <h3>Hospital Admins</h3>
        <p><?php echo $result_hospitals['hospitals']; ?></p>
    </div>

    <div class="card">
        <h3>Total Vaccine Stock</h3>
        <p><?php echo $result_vaccine_stock['total_stock']; ?></p>
    </div>

    <div class="card">
        <h3>Pending Appointments</h3>
        <p><?php echo $result_pending_appointments['pending']; ?></p>
    </div>
    <div class="card">
        <h3>Approved Appointments</h3>
        <p><?php echo $result_approved_appointments['approved']; ?></p>
    </div>
    <div class="card">
        <h3>Completed Appointments</h3>
        <p><?php echo $result_completed_appointments['completed']; ?></p>
    </div>
</div>

</body>
</html>

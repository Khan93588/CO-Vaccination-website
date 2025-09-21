<?php
session_start();
include '../admin/include/db.php'; // Ensure correct path to database connection

// Check if the user is logged in as a hospital admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Hospital') {
    header("Location: hospital_login.php");
    exit();
}

$hospital_id = $_SESSION['hospital_id'];

// Fetch dashboard data
$queries = [
    'patients' => "SELECT COUNT(*) AS total FROM users WHERE hospital_id = ?",
    'pending_appointments' => "SELECT COUNT(*) AS count FROM appointments WHERE hospital_id = ? AND status = 'Pending'",
    'approved_appointments' => "SELECT COUNT(*) AS count FROM appointments WHERE hospital_id = ? AND status = 'Approved'",
    'completed_appointments' => "SELECT COUNT(*) AS count FROM appointments WHERE hospital_id = ? AND status = 'Completed'",
    'vaccine_stock' => "SELECT SUM(stock) AS total_stock FROM vaccine_data WHERE hospital_id = ?"
];

$results = [];

foreach ($queries as $key => $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $hospital_id);
    $stmt->execute();
    $results[$key] = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Dashboard</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f4f4f4; 
            margin: 0; 
            padding: 0;
        }
        .header {
            background: #2C3E50; 
            color: white; 
            padding: 15px; 
            text-align: center; 
            font-size: 24px; 
            font-weight: bold;
        }
        .container {
            width: 90%;
            margin: 20px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 2px 2px 10px gray;
        }
        .card h3 {
            margin: 10px 0;
            color: #333;
        }
        .card p {
            font-size: 22px;
            font-weight: bold;
            color: #2C3E50;
        }
        .navigation {
            background: #34495E;
            padding: 10px;
            text-align: center;
        }
        .navigation a {
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 18px;
            margin: 0 10px;
        }
        .navigation a:hover {
            background: #1ABC9C;
            border-radius: 5px;
        }
        .icon {
            font-size: 40px;
            color: #3498DB;
        }
    </style>
</head>
<body>

<div class="header">🏥 Hospital Dashboard</div>

<div class="navigation">
    <a href="manage_patients.php">👨‍⚕️ Patients</a>
    <a href="vaccinate_patient.php">📅 Appointments</a>
    <a href="vaccine_stock.php">💉 Vaccines</a>
    <a href="vaccination_records.php">📜 Records</a>
    <a href="logout.php">🔴 Logout</a>
</div>

<div class="container">
    <div class="card">
        <div class="icon">👨‍⚕️</div>
        <h3

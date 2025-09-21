<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Status</title>
    <link rel="stylesheet" href="style.css">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php  include 'include/nav.php'; 

include 'admin/include/db.php';



if (!isset($_SESSION['user_id'])) {
    die("<div class='alert alert-danger text-center mt-5'>Please <a href='login.php'>login</a> first to book an appointment.</div>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_SESSION['user_id'];
    $hospital_id = $_POST['hospital_id'];
    $appointment_date = $_POST['appointment_date'];

    $sql = "INSERT INTO appointments (patient_id, hospital_id, appointment_date, type, status)
            VALUES ('$patient_id', '$hospital_id', '$appointment_date', 'Vaccination', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        $message = "Appointment booked successfully! Our team will confirm it soon.";
        $alertType = "success";
    } else {
        $message = "Error booking appointment: " . mysqli_error($conn);
        $alertType = "danger";
    }
}
?>



<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="alert alert-<?php echo $alertType; ?> text-center">
                <?php echo $message; ?>
            </div>
            <div class="text-center">
                <a href="index.php" class="btn btn-primary">Go to Home</a>
                <a href="dashboard.php" class="btn btn-success">My Appointments</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

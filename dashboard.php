<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'include/nav.php';
include 'admin/include/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// echo $_SESSION['user_name'];

$user_id = $_SESSION['user_id'];
$query = "SELECT a.appointment_id, h.name AS hospital_name, a.appointment_date, a.status 
          FROM appointments a
          JOIN hospitals h ON a.hospital_id = h.hospital_id
          WHERE a.patient_id = '$user_id'";

$result = mysqli_query($conn, $query);
?>
<style>
    .heading{
        font-size: 60px;
        color: darkblue;
        font-family: blod;
    }
    .card{
        border: 4px solid #3c6382;
        border-radius: 20px;
      
    }
    .tbhead{
        font-size:20px;
        text-align: center;
        color: var(--dark-blue);
    }
    .tbsubhead{
        font-size: 15px;
        padding: 4px;
    }
    .btn-danger{
        padding: 8px;
        font-size: 18px;
        background-color: #3c6382;
        border: 2px solid black;
        
    }
</style>



<div class="container mt-5">
    <h2 class=" heading text-center" data-aos="fade-up">Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>

    <div class="card mt-4 shadow-lg">
        <div class="card-body">
            <h4 class="tbhead" data-aos="fade-left">Your Appointments</h4>
            <table class="table table-bordered">
                <thead class="table-primary">
                    <tr class="tbsubhead" data-aos="fade-right">
                        <th>Appointment ID</th>
                        <th>Hospital</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['appointment_id']; ?></td>
                            <td><?php echo $row['hospital_name']; ?></td>
                            <td><?php echo $row['appointment_date']; ?></td>
                            <td>
                                <?php
                                if ($row['status'] == 'Pending') {
                                    echo "<span class='badge bg-warning'>Pending</span>";
                                } elseif ($row['status'] == 'Approved') {
                                    echo "<span class='badge bg-success'>Approved</span>";
                                } else {
                                    echo "<span class='badge bg-danger'>Rejected</span>";
                                }
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="logout.php" class="btn btn-danger" data-aos="fade-up">LogOut</a>
    </div>
</div>
<script>
  AOS.init();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

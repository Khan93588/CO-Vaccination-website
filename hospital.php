
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $hospital['name']; ?></title>
    <link rel="stylesheet" href="style.css">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php 
session_start();
include 'include/nav.php';
include 'admin/include/db.php';
if (!isset($_GET['id'])) {
    die("Invalid Request");
}
$hospital_id = $_GET['id'];
$query = "SELECT * FROM hospitals WHERE hospital_id = $hospital_id";
$result = mysqli_query($conn, $query);
$hospital = mysqli_fetch_assoc($result);
?>
<style>
    .card {
            transition: 0.3s;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .card:hover {
            transform: translateY(-5px);
            border:5px solid #0a3d62;
         
          }
.card-title{
  font-size: 25px;
  font-family: bold;
  color: blue;
}
 .card-text{
  font-size:16px ;
 }  
 .strong{
  color: #0a3d62;
 }  
.btn-primary{
        padding: 8px;
        border-radius: 50px;
        font-size: 14px;
        background-color: #3c6382;
        border: 2px solid black;
}
.alert {
    font-size: 12px;
    border: 2px solid red;
    color: #0a3d62;
}
</style>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-lg">
                <div class="card-body">
                    <h2 class="card-title "><?php echo $hospital['name']; ?></h2>
                    <p class="card-text"><strong>Address:</strong> <?php echo $hospital['location']; ?></p>
                    <p class="card-text"><strong>Contact:</strong> <?php echo $hospital['contact']; ?></p>

                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <hr>
                        <h3 class="mt-4 card-title">Book Your Appointment</h3>
                        <form action="process_appointment.php" method="POST">
                            <input type="hidden" name="hospital_id" value="<?php echo $hospital_id; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label card-text">Select Appointment Date:</label>
                                <input type="date" name="appointment_date" class="form-control" required style="font-size:14px">
                            </div>

                            <button type="submit" class="btn btn-primary">Book Now</button>
                        </form>
                    <?php } else { ?>
                        <div class="alert alert-warning mt-3">
                            <strong class="card-text">Note: <br></strong > <a href="register.php" class="alert-link" style="color:darkblue"> Register</a> or <a href="login.php" class="alert-link"  style="color:darkblue">Login</a> to book an appointment.
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

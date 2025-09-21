<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.mb-3{
        width:100%;
        height: 80px;
    }
    .form-lable{
        height: 40px;
    }
    .mb-3 .form-label{
font-size: 20px;
    }
</style>

</head>
<body>

<?php 
session_start();
include 'admin/include/db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            // Store user details in session
            $_SESSION['user_id'] = $user['user_id']; // Fix incorrect key
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role']; // Store role

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "<div class='alert alert-danger'>Incorrect password.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>User not found.</div>";
    }
}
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
    .alert{
        font-size: 14px;
        border: 2px solid red;
    }
</style>
<?php
include 'include/nav.php';
?>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card shadow-lg"  data-aos="fade-right">
                <div class="card-body">
                    <h2 class="text-center"  style="font-size: 50px;  font-family:bold;color:darkblue">Login</h2>
                    <?php echo $message; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label" style="color:#0a3d62">Email Address</label>
                            <input type="email" name="email" class="form-control" required style="font-size: 18px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color:#0a3d62">Password</label>
                            <input type="password" name="password" class="form-control" required style="font-size: 18px;">
                        </div>

                        <button type="submit" class="btn btn-primary w-100"  style="height: 40px; font-size:18px;" >Login</button>
                    </form>
                    <br>
                    <p class="mt-3 text-center" style="font-size:14px;">Don't have an account? <a href="register.php">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  AOS.init();
</script>

</body>
</html>

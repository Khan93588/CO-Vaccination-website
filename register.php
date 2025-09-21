<?php

include 'admin/include/db.php';

$message = ""; // Message variable for success/error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city_id = mysqli_real_escape_string($conn, $_POST['city_id']);
    
    $role = "Patient"; // Role is always 'Patient'
    $approved = "Pending"; // Default status is Pending

    $sql = "INSERT INTO users (name, email, password, phone, role, address, city_id, approved) 
            VALUES ('$name', '$email', '$password', '$phone', '$role', '$address', '$city_id', '$approved')";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login here</a>.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch cities for dropdown
$city_query = "SELECT * FROM city";
$city_result = mysqli_query($conn, $city_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration</title>
    <link rel="stylesheet" href="style.css">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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
    /* .mb-3{
        width:100%;
        height: 80px;
    } */
    .form-control{
        height: 40px;
    }
    .mb-3 .form-label{
font-size: 18px;
    }
</style>
</head>
<body>

<?php include 'include/nav.php'; ?>  <!-- Include Navbar -->

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card shadow-lg"  data-aos="fade-left">
                <div class="card-body">
                    <h2 class="text-center" style="font-size: 50px;  font-family:bold; color:darkblue">Registration</h2>
                    <?php echo $message; ?> <!-- Show success/error message -->

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label" style="color:#0a3d62">Full Name:</label>
                            <input type="text" name="name" class="form-control" required style="font-size: 18px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color:#0a3d62">Email Address:</label>
                            <input type="email" name="email" class="form-control" required style="font-size: 18px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color:#0a3d62">Password:</label>
                            <input type="password" name="password" class="form-control" required style="font-size: 18px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color:#0a3d62">Phone Number:</label>
                            <input type="text" name="phone" class="form-control" required style="font-size: 18px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color:#0a3d62">Address:</label>
                            <textarea name="address" class="form-control" required style="font-size: 14px;"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color:#0a3d62">City:</label>
                            <select name="city_id" class="form-select" required style="font-size: 14px;">
                                <option value="" >Select City</option>
                                <?php while ($city = mysqli_fetch_assoc($city_result)) { ?>
                                    <option value="<?php echo $city['city_id']; ?>"><?php echo $city['city_name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 "  style="height: 40px;font-size:18px">Register</button>
                    </form>

                    <p class="mt-3 text-center"  style="font-size:14px;">Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  AOS.init();
</script>

</body>
</html>

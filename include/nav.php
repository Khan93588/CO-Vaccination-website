<?php
if(session_status() === PHP_SESSION_NONE)
    session_start();
    ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

<style>
    /* #navbarNav a {
        font-size: 1.7rem;
        margin-left: 0.7rem;
        padding: 0.5rem 2rem;
        border-radius: 0.5rem;
        color: var(--dark-blue);
    } */



  
    nav {
        width: 100%;
        height: 80px;
        /* display: flex;
        align-items: start;
        justify-content: space-between; */
        /* position: fixed; */
        /* top: 0;
        left: 0;
        z-index: 1000;
        padding: 2rem; */
        background:linear-gradient(#B9D9EB,#B2FFFF);
    } 

    nav .logo {
        font-size: 2.5rem;
        color: white;
        color: var(--dark-blue);
    }

    nav .logo span {
        color: var(--blue);
        text-decoration: none;

    }

    nav #navbarNav a {
        font-size: 1.7rem;
        margin-left: 0.7rem;
        padding: 0.5rem 2rem;
        border-radius: 0.5rem;
        color: var(--dark-blue);
    }

    nav #navbarNav a.active,
    nav #navbarNav a:hover {
        /* background: var(--blue); */
        color: darkblue;
        /* box-shadow: 0 0.5rem 1rem rgba(0, 195, 255, 0.1); */
        box-shadow: 0px 4px rgb(0, 195, 255);
    }

    /* 
header .sticky {
  background: #fff;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
} */
</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image.png" href="images/covid-19.png" />
    <title>CO-Vaccination</title>
   <link rel="stylesheet" href="style.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- scroll fade cdn -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>


<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">

        <a href="index.php" class="logo "><img src="images/covid-19.png" alt="logo" height="80px" width="80ppx" style="border-radius: 100px; margin-top:0px" data-aos="fade-up"><span >CO-Vaccine</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav" data-aos="fade-left">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="symptoms.php">Symptoms</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="prevention.php">Prevent</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="appointment.php">Appointment</a>
                </li>

                <?php if (isset($_SESSION['user_id'])) { ?>
                    <?php if ($_SESSION['role'] === 'Patient') { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">Dashboard</a>
                        </li>
                    <?php } ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                <?php }?>

            </ul>
        </div>

    </div>
</nav>

</head>
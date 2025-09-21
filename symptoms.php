<?php
include 'include/nav.php';

include 'admin/include/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" href="style.css">
</head>


<style>



  /* symptoms  */
  


  .symptoms {
  background: url(./images/background-img.jpg) no-repeat;
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
}


.symptoms .heading{
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 50px ;
    font-family:bold;
    color: darkblue;
}

.symptoms .column {
  display: flex;
  align-items: center;
  justify-content: center;
}

.symptoms .column .main-image img {
  width: 43vh;
}

.symptoms .column .box-container {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
}

.symptoms .column .box-container .box {
  margin: 1rem;
  text-align: center;
}

.symptoms .column .box-container .box img {
  width: 20rem;
  padding: 1rem;
}

.symptoms .column .box-container .box h3 {
  font-size: 2rem;
  color: var(--blue);
}

</style>

<body>


<section class="symptoms" id="symptoms">
      <h1 class="heading" data-aos="fade-up">covid-19 symptoms</h1>
      <div class="column">
          <div class="main-image">
              <img src="./images/main-symp-img.png" alt="" data-aos="fade-left">
          </div>
          <div class="box-container">
              <div class="box">
                  <img src="./images/symp-a.png" alt="" data-aos="fade-up">
                  <h3 style="color: blue;" data-aos="fade-left">dry cough</h3>
              </div>
              <div class="box">
                <img src="./images/symp-b.png" alt="" data-aos="fade-up">
                <h3 style="color: blue;" data-aos="fade-left">sore throat</h3>
             </div>
             <div class="box">
                <img src="./images/symp-c.png" alt="" data-aos="fade-up">
                <h3 style="color: blue;" data-aos="fade-left">cold</h3>
             </div>
             <div class="box">
                <img src="./images/symp-d.png" alt="" data-aos="fade-up">
                <h3 style="color: blue;" >fever</h3>
             </div>
             <div class="box">
                <img src="./images/symp-e.png" alt="" data-aos="fade-up">
                <h3 style="color: blue;" >headache</h3>
             </div>
             <div class="box">
                <img src="./images/symp-f.png" alt="" data-aos="fade-up">
                <h3 style="color: blue;">vomiting</h3>
             </div>
            </div>
  </section>
  <script>
  AOS.init();
</script>
</body>
</html>




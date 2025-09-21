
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


<style>


.prevent .box-container {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
}



.prevent .heading{
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 50px ;
    font-family:bold;
    color: darkblue;
}

.prevent .box-container .box {
  flex: 1 1 30rem;
  border-radius: 0.5rem;
  margin: 1rem;
  padding: 1rem;
  text-align: center;
}
.prevent .box-container .box img {
  height: 12rem;
  padding: 1rem;
}
.prevent .box-container .box h3 {
  color: var(--blue);
  font-size: 2rem;
}
.prevent .box-container .box p {
  color: var(--dark-blue);
  font-size: 1.4rem;
  padding: 1rem;
}
.prevent .box-container .box:hover {
  box-shadow: 4px 4px 4px rgb(0, 195, 255);
}

    </style>
</head>
<body>


<section class="prevent" id="prevent">

    <h1 class="heading" data-aos="fade-up">how to prevent virus</h1>

    <div class="box-container">

        <div class="box">
            <img src="./images/pre-1.png" alt="" data-aos="fade-up">
            <h3 style="color: blue;" data-aos="fade-left">wash your place</h3>
            <p data-aos="fade-left">Regular household cleaning and disinfection products will effectively eliminate the virus from the surfaces.For cleaning and disinfecting households with suspected or confirmed COVID-19 surface virucidal disinfectent,such as 0.05% sodium hypochlorite and products based on ethanol should be used</p>
        </div>
        <div class="box">
            <img src="./images/pre-2.png" alt="" data-aos="fade-up">
            <h3 style="color: blue;" data-aos="fade-left">maintain social distance</h3>
            <p data-aos="fade-left">This involves avoiding public gatherings, limiting the number of visitors to your home, staying at home more often, keeping a safe distance from other people and catching up with friends and family virtually instead of in person.</p>
        </div>
        <div class="box">
            <img src="./images/pre-3.png" alt="" data-aos="fade-up">
            <h3 style="color: blue;" data-aos="fade-left">dont touch face</h3>
            <p data-aos="fade-left">Try to avoid touching the eyes, nose and mouth, which can be an effective way of halting the spread of diseases. Viruses can live for days on surfaces from desktops to door handles, and once on our hands can be transferred into our bodies through these entry points.</p>        
        </div>
        <div class="box">
            <img src="./images/pre-4.png" alt="" data-aos="fade-up">
            <h3 style="color: blue;" data-aos="fade-left">wash your hands</h3>
            <p data-aos="fade-left">To prevent contamination, good hand washing techniques must be practised. Hand washing is also the least expensive measure to prevent transmission of nosomical infections. Hand washing is just one important way of avoiding transmission of organisms present on the hands.</p>
        </div>
        <div class="box">
            <img src="./images/pre-5.png" alt="" data-aos="fade-up">
            <h3 style="color: blue;" data-aos="fade-left">use napkins</h3>
            <p data-aos="fade-left">Napkins are clean substances. These help to wipe your face and hands in case you have touched your face or touched anything outdoor. Always have a pack of napkins. </p>
        
        </div>
        <div class="box">
            <img src="./images/pre-6.png" alt="" data-aos="fade-up">
            <h3 style="color: blue;" data-aos="fade-left">wear a mask</h3>
            <p data-aos="fade-left">Make wearing a mask a normal part of being around other people. The appropriate use, storage and cleaning or disposal of masks are essential to make them as effective as possible.</p>
        </div>
    </div>
  </section>

  <script>
  AOS.init();
</script>


</body>
</html>
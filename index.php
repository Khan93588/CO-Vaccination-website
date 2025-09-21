<?php
include 'include/nav.php';
include 'admin/include/db.php';

// Get selected city ID from URL (if any)
$selected_city_id = isset($_GET['city_id']) ? $_GET['city_id'] : "";
?>
<!-- Hero Section -->
<!-- <div class="hero">
    <h1>Get Vaccinated, Stay Safe! 💉</h1>
    <p>Choose your city and book your vaccination appointment now.</p>
</div> -->
<style>
    .home .content .btn {
        display: inline-block;
        padding: 0.7rem 3rem;
        color: #fff;
        background: rgb(119, 188, 245);
        border-radius: 0.5rem;
        /* box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); */
        margin-top: 1rem;
        font-size: 1.7rem;
    }

    .home .content .btn:hover {
        background: var(--dark-blue);
        box-shadow: 0 0.2rem 1rem rgb(0, 195, 255);
    }

    /* precuation css */
    .precautions .column {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
    }




    .precautions .heading {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        font-family: bold;
        color: darkblue;
    }

    .precautions .column .box-container {
        margin: 1.5rem;
        flex: 1 1 50rem;
        border: 0.1rem solid rgba(0, 0, 0, 0.1);
        /* box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); */
        box-shadow: 0 0.5rem 1rem rgb(0, 195, 255);
        border-radius: 0.5rem;
    }

    .precautions .column .box-container .title {
        padding: 1.5rem 0.5rem;
        text-align: center;
        font-size: 2.5rem;
        background: var(--blue);
        color: #fff;
    }

    .precautions .column .box-container:last-child .title {
        background: #ff6666;
    }

    .precautions .column .box-container .box {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 1rem;
    }

    .precautions .column .box-container .box img {
        width: 15rem;
        padding: 1rem;
    }

    .precautions .column .box-container .box h3 {
        font-size: 2rem;
        color: var(--blue);
    }

    .precautions .column .box-container .box p {
        font-size: 1.2rem;
        color: var(--dark-blue);
        padding: 1rem 0;
    }
</style>
<section class="home" id="Home" style="padding: 0px;">
    <!-- video coding -->
    <div id="carouselExample" class="carousel slide" data-ride="carousel"  data-aos="fade-up">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <video class="d-block w-100 h-50%" autoplay muted loop>
                    <source src="images/covid-19video.mp4" type="video/mp4" />
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    </div>
    <!-- prevention coding -->
    <div class="row">
        <div class="col-md-6">
            <div class="img-box" style="display:flex; justify-content:center" data-aos="fade-up">
                <img src="images/preventa.jpg" alt="preventation img" height="400px" width="400px" style="margin-top:20px; border-radius:20px; box-shadow: 0px 4px 10px 2px rgb(0, 195, 255);">
            </div>
        </div>
        <div class="col-md-6">
            <div class="content">
                <h1 style="color: darkblue;" data-aos="fade-right">Prevention from corona virus</h1>
                <h3 data-aos="fade-left">stay home, stay safe</h3><br>
                <p style="font-size: 18px;" data-aos="fade-rigt">Stay safe from COVID-19! Wear a mask, keep distance, and get your vaccine. <br>
                    Click the button below to learn more.</p>
                <a href="prevention.php" class="btn" data-aos="fade-up">how to prevent</a>
            </div>
        </div>
    </div>
    <!-- precuation coding -->
    <section class="precautions" id="precautions">
        <h1 class="heading" data-aos="fade-up">take precautions against covid-19</h1>
        <div class="column">
            <div class="box-container" data-aos="fade-up">
                <h3 class="title" data-aos="fade-right">things you should DO</h3>
                <div class="box">
                    <img src="./images/do-img1.png" alt="" data-aos="fade-up">
                    <div class="info" data-aos="fade-left">
                        <h1>wash your hands</h1>
                        <p>Practicing appropriate hand hygiene can prevent respiratory illness3 and is also known to curb the transmission of viruses and bacteria causing common colds, flu and pneumonia. An increase in handwashing among susceptible communities would potentially help in preventing and controlling the spread of COVID-19.</p>
                    </div>
                </div>
                <div class="box">
                    <img src="./images/do-img2.png" alt="" data-aos="fade-up">
                    <div class="info" data-aos="fade-left">
                        <h1>always wear a mask</h1>
                        <p>Wear a mask: Wear a well-fitting three-layer mask, especially when you can’t physically distance, or if you’re indoors. Clean your hands before putting on and taking off a mask.</p>
                    </div>
                </div>
                <div class="box">
                    <img src="./images/do-img3.png" alt="" data-aos="fade-up">
                    <div class="info" data-aos="fade-left">
                        <h1>stay home during fever</h1>
                        <p>Stay home and self-isolate even if you have minor symptoms such as cough, headache, mild fever, until you recover. Call your health care provider or hotline for advice. Have someone bring you supplies. If you need to leave your house or have someone near you, wear a medical mask to avoid infecting others.
                        </p>
                    </div>
                </div>
            </div>
            <div class="box-container">
                <h3 class="title" data-aos="fade-up">things you should NOT DO</h3>
                <div class="box">
                    <img src="./images/dont-img1.png" alt=""data-aos="fade-up">
                    <div class="info" data-aos="fade-right">
                        <h1>avoid close contact with animals</h1>
                        <p>Coronaviruses are a large family of viruses. Some coronaviruses cause cold-like illnesses in people, while others cause illness in certain types of animals, such as cattle, camels, and bats. Some coronaviruses, such as canine and feline coronaviruses, infect only animals and do not infect people.</p>
                    </div>
                </div>
                <div class="box">
                    <img src="./images/dont-img2.png" alt="" data-aos="fade-up">
                    <div class="info" data-aos="fade-right">
                        <h1>avoid close contact with peoples</h1>
                        <p>Avoid close contact with people who are sick. If possible, maintain 6 feet between the person who is sick and other household members.</p>
                    </div>
                </div>
                <div class="box">
                    <img src="./images/dont-img3.png" alt="" data-aos="fade-up">
                    <div class="info" data-aos="fade-right">
                        <h1>avoid crowded area</h1>
                        <p>You can protect yourself by avoiding or limiting time spent in crowded places, poorly ventilated, indoor locations, keeping physical distancing</p>
                    </div>
                </div>
            </div>
        </div>

    </section>


</section>
<?php
include 'include/footer.php'
?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  AOS.init();
</script>
</body>

</html>
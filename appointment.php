
<?php
include 'include/nav.php';
include 'admin/include/db.php';

// Get selected city ID from URL (if any)
$selected_city_id = isset($_GET['city_id']) ? $_GET['city_id'] : "";

?>
<style>
  .heading{
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 50px ;
    font-family:bold;
   color: darkblue;
}
.hospital-card {
            transition: 0.3s;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .hospital-card:hover {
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
.btnview{
 border: 2px solid #0a3d62;
 padding: 6px;
 border-radius: 50px;
 text-decoration: none;
 font-size: 12px;
 background-color:rgb(122, 193, 252);
 color: #fff;

}
</style>
<section id="booking" style="padding:20px">
<h1 class="heading"  data-aos="fade-up">Vaccine Appointment</h1>
<h4  data-aos="fade-up" style="text-align: center; font-size:18px;padding:10px;color:#3c6382">Choose your city and book your vaccination appointment now.</h4>
  <!-- search bar -->
  <div class="container mt-5">
        <div class="city-select"  data-aos="flip-left">
            <form method="GET" action="">
                <label class="form-label fw-bold" style="font-size: 18px;color: #0a3d62">Select Your City:</label>
                <select class="form-select" name="city_id" onchange="this.form.submit()" style="border: 2px solid 0a3s62; padding:10px;border-radius:100px;font-size:16px">
                    <option value="" style="font-size: 16px;">Choose City</option>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM city");
                    while ($row = mysqli_fetch_assoc($result)) {
                        $selected = ($row['city_id'] == $selected_city_id) ? "selected" : "";
                        echo "<option value='" . $row['city_id'] . "' $selected>" . htmlspecialchars($row['city_name']) . "</option>";
                    }
                    ?>
                </select>
            </form>
        </div>
    </div>
    <!-- Hospital List -->
    <div class="container mt-4">
        <div class="row">
            <?php
            if (!empty($selected_city_id)) {
                $stmt = $conn->prepare("SELECT * FROM hospitals WHERE city_id = ? AND approved = 'Yes'");
                $stmt->bind_param("i", $selected_city_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($hospital = $result->fetch_assoc()) {
                        echo "<div class='col-md-4'>
                            <div class='card hospital-card shadow-sm mb-4'>
                                <div class='card-body text-center'>
                                    <h5 class='card-title'>" . htmlspecialchars($hospital['name']) . "</h5>
                                    <p class='card-text'><strong class='strong'>📍 Location:</strong> " . htmlspecialchars($hospital['location']) . "</p>
                                    <p class='card-text'><strong class='strong'>📞 Phone:</strong> " . htmlspecialchars($hospital['contact']) . "</p>
                                    <a href='hospital.php?id=" . $hospital['hospital_id'] . "' class='btnview'>View Details</a>
                                </div>
                            </div>
                          </div>";
                    }
                } else {
                    echo "<h3> <b> <div class='col-12 text-center'><p class='text-danger'>No hospitals available in this city.</p></div> </b></h3>";
                }
                $stmt->close();
            } else {
                echo "  <h3>  <div class='col-12 text-center'>  <h3> <p class='text-secondary'>Select a city to see available hospitals.</p> </div> </h3>";
            }
            ?>
        </div>
    </div>


</section>


<script>
  AOS.init();
</script>

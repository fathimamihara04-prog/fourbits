<?php
include('adminHeader.php');
$q='select * from `hod` order by id desc';
// echo $q;
$e=mysqli_query($conn,$q);
?>
<!-- Contact 2 Section -->
    <section id="contact-2" class="contact-2 section">

      <!-- Map Section 
      <div class="map-container mb-5">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>-->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- Contact Info 
        <div class="row g-4 mb-5" data-aos="fade-up" data-aos-delay="300">
          <div class="col-md-6">
            <div class="contact-info-card">
              <div class="icon-box">
                <i class="bi bi-geo-alt"></i>
              </div>
              <div class="info-content">
                <h4>Location</h4>
                <p>482 Pine Street, Seattle, Washington 98101</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="contact-info-card">
              <div class="icon-box">
                <i class="bi bi-telephone"></i>
              </div>
              <div class="info-content">
                <h4>Phone &amp; Email</h4>
                <p>+1 (206) 555-0192</p>
                <p>connect@example.com</p>
              </div>
            </div>
          </div>
        </div>-->

        <!-- Contact Form -->
        <div class="row justify-content-center mb-5" data-aos="fade-up" data-aos-delay="200">
          <div class="col-lg-10">
            <div class="contact-form-wrapper">
              <h2 class="text-center mb-4">Add HOD's</h2>

              <form action="" method="post" class="">
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="text" class="form-control" name="name" placeholder="Your Name" required="">
                    </div>
                  </div>

                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="text" class="form-control" name="department" placeholder="Department" required="">
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="email" class="form-control" name="email" placeholder="Email Address" required="">
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="password" class="form-control" name="password" placeholder="Password" required="">
                    </div>
                  </div>
                  
         

                  <div class="col-12">
                   
                  </div>

                  <div class="col-12 text-center">
                    <button type="submit" name="register" class="btn-submit">register</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Contact 2 Section -->



    <section id="featured-agents" class="featured-agents section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Registered HOD's</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">


        <?php
            while($row=mysqli_fetch_array($e)){
                $id=$row['id'];
                $qrysts="select * from `login` where `userid`='$id' and `usertype`='hod' ";
                $exe=mysqli_query($conn,$qrysts);
                // $fetch=mysqli_fetch_array($exe);
            ?>
          <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="featured-agent">
              <div class="agent-wrapper">
                <!-- <div class="agent-photo">
                  <img src="assets/img/real-estate/agent-3.webp" alt="Featured Agent" class="img-fluid">
                  <div class="overlay-info">
                    <div class="contact-actions">
                      <a href="tel:+14155678901" class="contact-btn phone" title="Call Now">
                        <i class="bi bi-telephone-fill"></i>
                      </a>
                      <a href="mailto:jennifer.adams@example.com" class="contact-btn email" title="Send Email">
                        <i class="bi bi-envelope-fill"></i>
                      </a>
                    </div>
                  </div>
                  <span class="achievement-badge">Star Agent</span>
                </div> -->
                <div class="agent-details">
                  <h4><?php echo $row['name']?></h4>
                  <span class="position"><?php echo $row['department']?></span>
                  <!-- <div class="location-info">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Beverly Hills</span>
                  </div> -->
                  <div class="expertise-tags">
                    <span class="tag"><?php echo $row['email']?></span>
                    <!-- <span class="tag">Celebrity Homes</span> -->
                  </div>
                  <!-- <a href="agent-profile.html" class="view-profile">View Profile</a> -->
                </div>
              </div>
            </div>
          </div><!-- End Featured Agent -->
          <?php } ?>

          
        </div>

        

      </div>

    </section><!-- /Featured Agents Section -->



    <?php
    include('commonfooter.php');
    ?>

    
<?php
if (isset($_REQUEST['register'])){
  $name=$_REQUEST['name'];
  $email=$_REQUEST['email'];
  $department=$_REQUEST['department'];
  $password=$_REQUEST['password'];

  $q="select count(*) as cnt from `hod` where `email`='$email'";
  echo $q;
  $e=$conn->query($q);
  $f=$e->fetch_array();
  $count=$e->num_rows;
  if ($f['cnt']>0){
    echo "<script>alert('Username alerady Exist!')</script>";
    // echo "location.href='studentReg.php'";
  }
  else{
    $qry="INSERT INTO `hod`(`name`, `email`, `department`) VALUES ('$name','$email','$department')";
    echo $qry;
    $res=$conn->query($qry);
    $qryLog = "INSERT INTO `login`(`userid`,`username`,`password`,`user_type`, `status`) VALUES ((SELECT MAX(`id`) FROM `hod`), '$email','$password','hod', 'active')";
    echo $qryLog;
    $res2 = $conn->query($qryLog);
    if($res && $res2){
        echo "<script>alert('Registration successfull')</script>";
        echo "<script>location.href = 'adminHod.php';</script>";
    }else{
        echo "<script>alert('Error Occured')</script>"; 
    }
  }
}
?>
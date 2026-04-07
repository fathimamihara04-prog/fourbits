       <?php
       include('commonheader.php')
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
              <h2 class="text-center mb-4">Register Now</h2>

              <form action="" method="post" class="">
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="text" class="form-control" name="name" placeholder="Your Name" required="">
                    </div>
                  </div>

                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="text" class="form-control" name="department" placeholder="your department" required="">
                    </div>
                  </div>
                  
                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="number" min="1" max="8" class="form-control" name="sem" placeholder="your semester" required="">
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="text" class="form-control" name="reg_no" placeholder="Register Number" required="">
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="email" class="form-control" name="email" placeholder="Email Address" required="">
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="tel" maxlength="10" class="form-control" name="phone" pattern="[6789][0-9]{9}" placeholder="Phone Number" required="">
                    </div>
                  </div>
                  
                  <div class="col-md-12">
                    <div class="form-group">
                      <input type="password" class="form-control" name="password" placeholder="Password" required="" pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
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
    <?php
    include('commonfooter.php');
    ?>

    
<?php
if (isset($_REQUEST['register'])){
  $name=$_REQUEST['name'];
  $email=$_REQUEST['email'];
  $phone=$_REQUEST['phone'];
  $department=$_REQUEST['department'];
  $sem=$_REQUEST['sem'];
  $reg_no=$_REQUEST['reg_no'];
  $password=$_REQUEST['password'];

  $q="select count(*) as cnt from `student` where `email`='$email'";
  echo $q;
  $e=$conn->query($q);
  $f=$e->fetch_array();
  $count=$e->num_rows;
  if ($f['cnt']>0){
    echo "<script>alert('Username alerady Exist!')</script>";
    // echo "location.href='studentReg.php'";
  }
  else{
    $qry="INSERT INTO `student`(`name`, `email`, `phone`, `department`, `sem`, `reg_no`) VALUES ('$name','$email','$phone','$department','$sem','$reg_no')";
    echo $qry;
    $res=$conn->query($qry);
    $qryLog = "INSERT INTO `login`(`userid`,`username`,`password`,`user_type`, `status`) VALUES ((SELECT MAX(`id`) FROM `student`), '$email','$password','student', 'inactive')";
    echo $qryLog;
    $res2 = $conn->query($qryLog);
    if($res && $res2){
        echo "<script>alert('Registration successfull')</script>";
    }else{
        echo "<script>alert('Error Occured')</script>"; 
    }
  }
}
?>
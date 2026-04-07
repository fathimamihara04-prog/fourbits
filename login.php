<?php
session_start();
include('commonheader.php');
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
              <h2 class="text-center mb-4">Login</h2>

              <form action="" method="post" class="">
                <div class="row g-3">

                  <div class="col-md-12">
                    <div class="form-group">
                      <input type="text" class="form-control" name="uname" placeholder="Username" required="">
                    </div>
                  </div>

                
                  <div class="col-md-12">
                    <div class="form-group">
                      <input type="password" class="form-control" name="password" placeholder="Password" required="">
                    </div>
                  </div>

                  <div class="col-12">
                   
                  </div>

                  <div class="col-12 text-center">
                    <button type="submit" name="register" class="btn-submit">Login</button>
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
    if(isset($_REQUEST['register'])){
        $uname=$_REQUEST['uname'];
        $password=$_REQUEST['password'];
        $qry="select * from `login` where `username` = '$uname' and `password` = '$password'";
        $result=$conn->query($qry);
        $row=$result->fetch_array();
        $count=$result->num_rows;
        if($count==0){
            echo "<script>alert('Invalid Username! ')</script>";
        }
        else{
            if($row['password']==$password){
                if($row['status']=='active'){
                    $_SESSION['user_id']=$row['userid'];
                    if($row['user_type']=='admin'){
                        // echo "<script>alert('Success')</script>";
                        echo "<script>location.href='adminHome.php'</script>";
                    }
                    elseif($row['user_type']=='hod'){
                        // echo "<script>alert('Success')</script>";
                        echo "<script>location.href='hodHome.php'</script>";
                    }
                    elseif($row['user_type']=='student'){
                        // echo "<script>alert('Success')</script>";
                        echo "<script>location.href='studentHome.php'</script>";
                    }

                }
                else{
                    echo "<script>alert('Not Aproved by HOD')</script>";
                }
            }
            else{
                echo "<script>alert('Incorrect password!')</script>";
            }
        }

    }
?>


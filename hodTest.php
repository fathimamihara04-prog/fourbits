<?php
include('hodHeader.php');
$q='select * from `assessment` order by id desc';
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
              <h2 class="text-center mb-4">Add Test</h2>

              <form action="" method="post" class="">
                <div class="row g-3">
                  <div class="col-md-12">
                    <div class="form-group">
                      <input type="text" class="form-control" name="title" placeholder="Title" required="">
                    </div>
                  </div>

                  
                  <!-- <div class="col-md-6">
                    <div class="form-group">
                      <input type="text" class="form-control" name="description" placeholder="Description" required="">
                    </div>
                  </div> -->
                  
                  <div class="col-md-12">
                    <div class="form-group">
                      <textarea name="description" id="" cols="8" rows="10" class="form-control" placeholder="Description" required=""></textarea>
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="text"  class="form-control" name="skill" placeholder="Skill" required="">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <input type="date"  class="form-control" name="date" placeholder="Date" required="">
                    </div>
                  </div>
                  
   
                  <div class="col-12 text-center">
                    <button type="submit" name="register" class="btn-submit">Add</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Contact 2 Section -->


    
    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Add Tests</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="testimonial-grid">

         <?php
            while($row=mysqli_fetch_array($e)){
               
            ?>

          <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="100">
            <div class="testimonial-card">
              <div class="testimonial-header">
                
                <div class="testimonial-meta">
                  <h3><?php echo $row['title']?></h3>
                  <h4>Skill: <?php echo $row['skill']?></h4>
                  <h4>Date: <?php echo $row['date']?></h4>

                </div>
              </div>
              <div class="testimonial-body">
                <i class="bi bi-chat-quote-fill quote-icon"></i>
                <p><?php echo $row['description']?></p>
              </div>

              <a href="hodViewReg.php?id=<?php echo $row['id']?>">View Registration</a>
            </div>
          </div>
          <?php
            }

          ?>

         

        </div>

      </div>

    </section><!-- /Testimonials Section -->





    <?php
    include('commonfooter.php');
    ?>

    
<?php
if (isset($_REQUEST['register'])){
  $title=$_REQUEST['title'];
  $description=$_REQUEST['description'];
  $skill=$_REQUEST['skill'];
  $date=$_REQUEST['date'];


    $qry="INSERT INTO `assessment`(`title`, `description`, `skill`, `date`) VALUES ('$title','$description','$skill','$date')";
    echo $qry;
    $res=$conn->query($qry);
    if($res){
        echo "<script>alert('Test added successfully')</script>";
    }else{
        echo "<script>alert('Error Occured')</script>"; 
    }
  }

?>
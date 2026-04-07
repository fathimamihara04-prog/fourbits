<?php
include('adminHeader.php');
$q='select * from `student` join `login` on `student`.`id` = `login`.`userid` 
    where `login`.`user_type` = "student" and `login`.`status` = "active" order by student.id desc';
// echo $q;
$e=mysqli_query($conn,$q);
?>




    <section id="featured-agents" class="featured-agents section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Registered Students</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">


        <?php
            while($row=mysqli_fetch_array($e)){
                $id=$row['id'];
                $qrysts="select * from `login` where `userid`='$id' and `user_type`='student' ";
                $exe=mysqli_query($conn,$qrysts);
                $fetch=mysqli_fetch_array($exe);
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
                  <span class="position"><?php echo $row['department']?>, SEM: <?php echo $row['sem']?></span>
                  <div class="location-info">
                    <span>Reg No : <?php echo $row['reg_no']?></span>
                  </div>
                  <div class="expertise-tags">
                    <span class="tag"><?php echo $row['email']?></span>
                    <span class="tag"><?php echo $row['phone']?></span>
                  </div>
                  <?php
                  //   if ($fetch['status'] == 'active'){

                  //   echo "<a href='adminStudents.php?id={$fetch['id']}&sts=inactive' class='btn btn-danger'>Make Inactive</a>";
                  //   }
                  //   else{ 
                  // echo "<a href='adminStudents.php?id={$fetch['id']}&sts=active' class='btn btn-success'>Make Active</a>";

                  //   }
                   ?> 
                  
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
    if(isset($_GET['id'])){
      $id=$_GET['id'];
      $sts=$_GET['sts'];
      $u="UPDATE `login`
          SET `status` = '$sts'
          WHERE `id` = $id";
          echo $u;
      $e=mysqli_query($conn,$u);
      echo '<script>location.href = "adminStudents.php";</script>';

      // header(("location: adminStudent.php"));
      if($e){
        echo"successfull";
        header(("location: adminStudents.php"));
      }
      $f=mysqli_fetch_array($e);
      header(("location: adminStudents.php"));
    }
  ?>
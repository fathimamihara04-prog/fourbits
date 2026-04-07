<?php
include('studentHeader.php');
$q = 'SELECT * FROM `assessment` ORDER BY `id` DESC';
$e = mysqli_query($conn, $q);
$uid = $_SESSION['user_id']; // logged-in student_id
?>

<!-- Testimonials Section -->
<section id="testimonials" class="testimonials section light-background">

  <div class="container section-title" data-aos="fade-up">
    <h2>Skill Tests</h2>
    <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
  </div>

  <div class="container">
    <div class="testimonial-grid">
      <?php
      while($row = mysqli_fetch_array($e)){

        // ✅ Check if already applied
        $aid = $row['id'];
        $check = "SELECT * FROM `assessmentreg` WHERE student_id='$uid' AND assessment_id='$aid'";
        $checkRes = mysqli_query($conn, $check);

        $alreadyApplied = mysqli_num_rows($checkRes) > 0;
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

          <?php if($alreadyApplied){ ?>
            <!-- Show "Applied" instead of Apply Now -->
            <button class="btn btn-success" disabled>Applied</button>
          <?php } else { ?>
            <!-- Normal Apply button -->
             <?php if ($row['date'] < date('Y-m-d')) { ?>
               <button class="btn btn-secondary" disabled>Expired</button>
             <?php } else { ?>
               <a href="studentTest.php?id=<?php echo $row['id']?>" class="btn btn-primary">Apply Now</a>
             <?php } ?>
          <?php } ?>
        </div>
      </div>

      <?php } ?>
    </div>
  </div>

</section>

<?php include('commonfooter.php'); ?>

<?php
// ✅ Insert only if not already applied
if(isset($_GET['id'])){
  $id = $_GET['id'];

  $check = "SELECT * FROM `assessmentreg` WHERE student_id='$uid' AND assessment_id='$id'";
  $res = mysqli_query($conn, $check);

  if(mysqli_num_rows($res) == 0){
      $u = "INSERT INTO `assessmentreg` (`student_id`, `assessment_id`, `status`) 
            VALUES ('$uid', '$id','Applied')";
      mysqli_query($conn, $u);
      echo "<script>window.location.href='studentTest.php';</script>";
      
  }

  echo "<script>window.location.href='studentTest.php';</script>";
  exit;
}
?>

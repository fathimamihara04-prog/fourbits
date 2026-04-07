<?php
include('adminHeader.php');

// ================= UPDATE POINT HANDLER =================
if (isset($_POST['register'])) {
    $student_id = intval($_POST['student_id']);   // sanitize input
    $skill_point = intval($_POST['skill_point']); // sanitize input

    // Ensure point is not NULL before adding
    $initQry = "UPDATE student SET point = 0 WHERE id = $student_id AND (point IS NULL OR point = '')";
    mysqli_query($conn, $initQry);

    $qry = "UPDATE student SET point = point + $skill_point WHERE id = $student_id";
    $res = mysqli_query($conn, $qry);

    if ($res) {
        echo "<script>window.location.href='adminMentors.php';</script>";
    } else {
        echo "<script>alert('Error Occurred: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch mentor + student details with multiple skills per student
$q = "SELECT s.id AS student_id, s.reg_no, s.email, s.phone, s.name AS student_name, 
             s.department, s.sem, s.point,
             GROUP_CONCAT(m.skill ORDER BY m.skill ASC SEPARATOR ', ') AS skills
      FROM mentor m
      LEFT JOIN student s ON m.student_id = s.id
      GROUP BY s.id, s.reg_no, s.email, s.phone, s.name, s.department, s.sem, s.point";

$e = mysqli_query($conn, $q);
if (!$e) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<style>
/* Mentor Card */
.featured-agent {
  background: #fff;
  border-radius: 15px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.featured-agent:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Skill Badges */
.skill-badge {
  display: inline-block;
  padding: 6px 12px;
  margin: 4px 4px 0 0;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
  color: #fff;
  box-shadow: 0 2px 5px rgba(0,0,0,0.15);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.skill-badge:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 10px rgba(0,0,0,0.25);
}

/* Assign colors dynamically */
.skill-badge.singing { background: linear-gradient(135deg,#FF9800,#F57C00); }
.skill-badge.dancing { background: linear-gradient(135deg,#9C27B0,#7B1FA2); }
.skill-badge.python { background: linear-gradient(135deg,#2196F3,#1565C0); }
.skill-badge.default { background: linear-gradient(135deg,#4CAF50,#2E7D32); }

/* Form Styling */
.mentor-form {
  margin-top: 15px;
}
.mentor-form input {
  width: 100%;
  padding: 8px 12px;
  border-radius: 8px;
  border: 1px solid #ddd;
  font-size: 0.9rem;
  margin-bottom: 8px;
}
.mentor-form button {
  width: 100%;
  background: #2196F3;
  border: none;
  color: #fff;
  padding: 8px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s;
}
.mentor-form button:hover {
  background: #1565C0;
}
</style>

<section id="featured-agents" class="featured-agents section">

  <div class="container section-title" data-aos="fade-up">
    <h2 class="fw-bold">Approved Mentors</h2>
    <p class="text-muted">Our talented mentors with diverse skills and expertise.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4 justify-content-center">

    <?php
      while($row = mysqli_fetch_array($e)){
    ?>
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="featured-agent shadow-sm p-4 h-100 d-flex flex-column justify-content-between">
          <div class="agent-wrapper text-center">
            <h4 class="fw-bold"><?php echo $row['student_name']; ?></h4>
            <span class="position text-muted d-block mb-2"><?php echo $row['department']; ?>, SEM: <?php echo $row['sem']; ?></span>
            <div class="location-info">
              <span class="d-block">Reg No: <strong><?php echo $row['reg_no']; ?></strong></span>
            </div>
            <div class="mt-3">
              <p class="mb-1"><strong>Contact:</strong></p>
              <span class="d-block text-primary"><?php echo $row['email']; ?></span>
              <span class="d-block"><?php echo $row['phone']; ?></span>
              <span class="d-block">Skill Point : <?php echo ($row['point'] !== null) ? $row['point'] : 0; ?></span>
            </div>
            <div class="mt-3">
              <p class="mb-1"><strong>Skills:</strong></p>
              <?php 
                $skills = explode(',', $row['skills']);
                foreach($skills as $skill){
                  $cls = "default";
                  $s = strtolower(trim($skill));
                  if($s == "singing") $cls = "singing";
                  elseif($s == "dancing") $cls = "dancing";
                  elseif($s == "python") $cls = "python";

                  echo '<span class="skill-badge '.$cls.'">'.ucfirst(trim($skill)).'</span>';
                }
              ?>
            </div>
          </div>
          <!-- <form class="mentor-form mt-3" method="post" action="">
            <input type="hidden" name="student_id" value="<?php echo $row['student_id']; ?>">
            <input type="number" name="skill_point" placeholder="Add Skill Points" required>
            <button type="submit" name="register">Add</button>
          </form> -->
        </div>
      </div>
    <?php } ?>

    </div>
  </div>
</section>

<?php 
include('commonfooter.php'); 
?>
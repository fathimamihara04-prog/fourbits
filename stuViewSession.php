<?php
include('studentHeader.php');
$student_id = $_SESSION['user_id'];

// Fetch upcoming sessions with mentor details + student_count
$sql = "SELECT s.id, s.title, s.description, s.skill, s.start_date, s.status, s.student_count,
               m.student_id AS mentor_student_id, m.id AS mentor_id, st.name AS mentor_name, st.email AS mentor_email, st.department AS mentor_department
        FROM session s
        INNER JOIN mentor m ON s.mentor_id = m.id
        INNER JOIN student st ON m.student_id = st.id
        WHERE s.status='Accepting Applications' 
        ORDER BY s.id desc";

$result = mysqli_query($conn, $sql);

// Handle Apply Button
if (isset($_POST['apply'])) {
    $session_id = $_POST['session_id'];

    // Prevent duplicate applications
    $check = mysqli_query($conn, "SELECT * FROM session_applications 
                                  WHERE student_id='$student_id' AND session_id='$session_id'");
    if (mysqli_num_rows($check) == 0) {
        // Check if session is still available (not full)
        $capacityQuery = mysqli_query($conn, "SELECT student_count FROM session WHERE id='$session_id'");
        $capacity = mysqli_fetch_assoc($capacityQuery)['student_count'];

        $appliedCountQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM session_applications WHERE session_id='$session_id'");
        $appliedCount = mysqli_fetch_assoc($appliedCountQuery)['total'];

        if ($appliedCount < $capacity) {
            // Insert with default status 'Registered'
            $insert = "INSERT INTO session_applications (student_id, session_id, applied_on, status) 
                       VALUES ('$student_id', '$session_id', NOW(), 'Registered')";
            mysqli_query($conn, $insert);

            echo "<script>alert('✅ You have successfully applied for the session!'); window.location.href='stuViewSession.php';</script>";
            exit;
        } else {
            echo "<script>alert('⚠️ Sorry, this session has reached maximum capacity.');</script>";
        }
    } else {
        echo "<script>alert('⚠️ You already applied for this session.');</script>";
    }
}
?>

<!-- Upcoming Sessions Section -->
<section id="sessions" class="py-5 bg-light">
  <div class="container" data-aos="fade-up">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Register for Sessions</h2>
      <p class="text-muted">Explore sessions hosted by mentors and apply to join.</p>
    </div>

    <div class="row g-4">
      <?php if($result && mysqli_num_rows($result) > 0){ 
        while($row = mysqli_fetch_assoc($result)){ 
          $today = date("Y-m-d");
          $isClosed = ($row['start_date'] < $today); // Check if session already started

          // Check if student already applied
          $appliedCheck = mysqli_query($conn, "SELECT status FROM session_applications 
                                               WHERE student_id='$student_id' AND session_id='".$row['id']."'");
          $alreadyApplied = mysqli_num_rows($appliedCheck) > 0;
          $appStatus = $alreadyApplied ? mysqli_fetch_assoc($appliedCheck)['status'] : null;

          // Count how many students already applied
          $countQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM session_applications WHERE session_id='".$row['id']."'");
          $appliedCount = mysqli_fetch_assoc($countQuery)['total'];

          $isFull = ($appliedCount >= $row['student_count']); // Check capacity
      ?>
        
        <div class="col-md-6 col-lg-4">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title text-primary"><?php echo htmlspecialchars($row['title']); ?></h5>
              <h6 class="text-muted mb-2">Skill: <?php echo htmlspecialchars($row['skill']); ?></h6>
              <p><b>Start Date:</b> <?php echo date("d M Y", strtotime($row['start_date'])); ?></p>
              <p><b>Seats:</b> <?php echo $appliedCount . "/" . $row['student_count']; ?></p>
              <p class="text-secondary small"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>

              <hr>
              <div class="mt-auto">
                <h6 class="fw-bold">👨‍🏫 Mentor Details</h6>
                <p class="mb-1"><b>Name:</b> <?php echo htmlspecialchars($row['mentor_name']); ?></p>
                <p class="mb-1"><b>Email:</b> <?php echo htmlspecialchars($row['mentor_email']); ?></p>
                <p class="mb-1"><b>Department:</b> <?php echo htmlspecialchars($row['mentor_department']); ?></p>
                <a href="stuViewMentorFeedback.php?mentor_id=<?php echo $row['mentor_id']; ?>">Mentor Feedbacks</a>
              </div>

              <!-- Application button / status -->
              <div class="mt-3">
                <?php if($row['mentor_student_id'] == $student_id) { ?>
                  <button class="btn btn-warning w-100" disabled>You are the Mentor</button>
                <?php } elseif($isClosed){ ?>
                  <button class="btn btn-danger w-100" disabled>Applications Closed (Session Started)</button>
                <?php } elseif($isFull) { ?>
                  <button class="btn btn-danger w-100" disabled>Applications Closed (Full)</button>
                <?php } elseif($alreadyApplied) { ?>
                  <button class="btn btn-secondary w-100" disabled>
                    Already Applied (<?php echo htmlspecialchars($appStatus); ?>)
                  </button>
                <?php } else { ?>
                  <form method="post">
                    <input type="hidden" name="session_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="apply" class="btn btn-primary w-100">Apply Now</button>
                  </form>
                <?php } ?>
              </div>

            </div>
          </div>
        </div>

      <?php } } else { ?>
        <div class="col-12 text-center">
          <div class="alert alert-info">No upcoming sessions available right now.</div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>

<?php include('commonfooter.php'); ?>

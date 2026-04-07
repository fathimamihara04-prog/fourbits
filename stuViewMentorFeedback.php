<?php
include('studentHeader.php');
 // Assuming there's a connection file for the database

// Get mentor_id from query parameter
$mentor_id = isset($_GET['mentor_id']) ? intval($_GET['mentor_id']) : 0;

// Fetch feedback for the specified mentor
$sql = "SELECT f.comment, s.title, s.start_date 
        FROM feedback f
        INNER JOIN session s ON f.session_id = s.id
        WHERE s.mentor_id = ? 
        ORDER BY s.start_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $mentor_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if feedback exists
$feedbackExists = mysqli_num_rows($result) > 0;

?>

<section id="feedback" class="py-5 bg-light">
  <div class="container" data-aos="fade-up">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Mentor Feedback</h2>
      <p class="text-muted">Feedback for the selected mentor based on their sessions.</p>
    </div>

    <div class="row g-4">
      <?php if ($feedbackExists) { 
        while ($row = mysqli_fetch_assoc($result)) { ?>
          <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title text-primary"><?php echo htmlspecialchars($row['title']); ?></h5>
                <p><b>Feedback : </b> <?php echo nl2br(htmlspecialchars($row['comment'])); ?></p>
              </div>
            </div>
          </div>
      <?php } } else { ?>
        <div class="col-12 text-center">
          <div class="alert alert-info">No feedback available for this mentor.</div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>

<?php include('commonfooter.php'); ?>
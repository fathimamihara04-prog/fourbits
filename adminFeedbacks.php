<?php
include('adminHeader.php');
include('connection.php');

// Example: fetch all feedbacks
$q = "
    SELECT f.id AS feedback_id, f.comment, f.submitted_at,
           stu.name AS student_name, stu.email AS student_email,
           ss.title AS session_title,
           mstu.name AS mentor_name, mstu.email AS mentor_email
    FROM feedback f
    JOIN student stu ON f.student_id = stu.id              -- student who gave feedback
    JOIN session ss ON f.session_id = ss.id                -- session details
    JOIN mentor m ON ss.mentor_id = m.id                   -- find mentor record
    JOIN student mstu ON m.student_id = mstu.id            -- mentor’s student record
    ORDER BY f.submitted_at DESC
";


$e = mysqli_query($conn, $q);
if (!$e) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<section id="featured-agents" class="featured-agents section">

  <div class="container section-title" data-aos="fade-up">
    <h2 class="fw-bold">Feedbacks/Complaints</h2>
    <p class="text-muted">View all feedbacks and complaints from students</p>
  </div>

  <div class="container">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>Student Name</th>
          <th>Email</th>
          <th>Session Title</th>
          <th>Mentor Name</th>
          <th>Feedback</th>
          <th>Submitted At</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($e)) { ?>
          <tr>
            <td><?php echo $row['student_name']; ?></td>
            <td><?php echo $row['student_email']; ?></td>
            <td><?php echo $row['session_title']; ?></td>
            <td><?php echo $row['mentor_name']; ?></td>
            <td><?php echo $row['comment']; ?></td>
            <td><?php echo $row['submitted_at']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</section>

<?php 
include('commonfooter.php'); 
?>

<?php
include('studentHeader.php');
$student_id = $_SESSION['user_id'];

// fetch completed sessions + certificates for this student
$q = "SELECT 
        se.id AS session_id,
        se.title AS session_title,
        se.start_date,
        se.skill,
        sa.status,
        c.file_path AS certificate_file
      FROM session_applications sa
      JOIN session se ON sa.session_id = se.id
      LEFT JOIN certificate c ON c.student_id = sa.student_id AND c.session_id = sa.session_id
      WHERE sa.student_id = '$student_id'
      order by se.id DESC";

$e = mysqli_query($conn, $q);
if(!$e){
    die("Query failed: " . mysqli_error($conn));
}
?>

<div class="container mt-5">
  <h2>My Completed Sessions & Certificates</h2>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Session Title</th>
        <th>Skill</th>
        <th>Start Date</th>
        <th>Status</th>
        <th>Certificate</th>
      </tr>
    </thead>
    <tbody>
      <?php if(mysqli_num_rows($e) > 0){ 
        while($row = mysqli_fetch_assoc($e)){ ?>
        <tr>
          <td><?php echo htmlspecialchars($row['session_title']); ?></td>
          <td><?php echo htmlspecialchars($row['skill']); ?></td>
          <td><?php echo htmlspecialchars($row['start_date']); ?></td>
          <td><?php echo htmlspecialchars($row['status']); ?><br><br>
          <?php
          if($row['status'] == 'Completed') {
              echo '<a href="studentFeedback.php?session_id='.$row['session_id'].'" class="btn btn-warning">Feedback/Complaint</a>';
          }
          ?>
          </td>
          <td>
            <?php if(!empty($row['certificate_file'])) { 
                $file = htmlspecialchars($row['certificate_file']);
                $fileUrl = $file;
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            ?>
                <?php if(in_array($ext, ['jpg','jpeg','png'])) { ?>
                    <img src="<?php echo $fileUrl; ?>" alt="Certificate" style="width:100px; height:auto; border:1px solid #ccc; border-radius:5px;">
                    <br>
                    <a href="<?php echo $fileUrl; ?>" target="_blank" class="btn btn-success btn-sm mt-1">View Full</a>
                    <a href="<?php echo $fileUrl; ?>" download class="btn btn-secondary btn-sm mt-1">Download</a>
                <?php } elseif($ext === 'pdf') { ?>
                    <a href="<?php echo $fileUrl; ?>" target="_blank" class="btn btn-success btn-sm">View PDF</a>
                    <a href="<?php echo $fileUrl; ?>" download class="btn btn-secondary btn-sm">Download</a>
                <?php } else { ?>
                    <a href="<?php echo $fileUrl; ?>" target="_blank" class="btn btn-success btn-sm">View File</a>
                <?php } ?>
            <?php } else { ?>
                <span class="text-danger">Not Uploaded/Completed</span>
            <?php } ?>
          </td>
        </tr>
      <?php } 
      } else { ?>
        <tr>
          <td colspan="5" class="text-center">No completed sessions found.</td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php include('commonfooter.php'); ?>

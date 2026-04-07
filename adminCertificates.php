<?php
include('adminHeader.php');

// fetch student, session, mentor + certificate
$q = "SELECT 
    s.id AS student_id,
    s.name AS student_name,
    s.reg_no,
    s.email,
    s.phone,
    s.department,
    s.sem,
    se.id AS session_id,
    se.title AS session_title,
    se.start_date,
    ms.name AS mentor_name,
    GROUP_CONCAT(m.skill SEPARATOR ', ') AS mentor_skills,
    c.file_path AS certificate_file
FROM session_applications sa
JOIN student s ON sa.student_id = s.id
JOIN session se ON sa.session_id = se.id
JOIN mentor m ON se.mentor_id = m.id
JOIN student ms ON m.student_id = ms.id
LEFT JOIN certificate c ON c.student_id = s.id AND c.session_id = se.id
WHERE sa.status = 'Completed'
GROUP BY s.id, se.id";

$e = mysqli_query($conn, $q);
if(!$e){
    die("Query failed: " . mysqli_error($conn));
}
?>

<div class="container mt-5">
  <h2>Completed Sessions - Student Certificates</h2>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Student</th>
        <th>Reg No</th>
        <th>Email</th>
        <th>Department</th>
        <th>Session</th>
        <th>Mentor</th>
        <th>Mentor Skills</th>
        <th>Certificate</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($e)){ ?>
      <tr>
        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
        <td><?php echo htmlspecialchars($row['reg_no']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['department']); ?></td>
        <td><?php echo htmlspecialchars($row['session_title']); ?></td>
        <td><?php echo htmlspecialchars($row['mentor_name']); ?></td>
        <td><?php echo htmlspecialchars($row['mentor_skills']); ?></td>
        <td>
          <?php if(!empty($row['certificate_file'])) { 
              $file = htmlspecialchars($row['certificate_file']); // stored filename only
              $fileUrl = "$file";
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
              <form action="uploadCertificate.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="student_id" value="<?php echo $row['student_id']; ?>">
                <input type="hidden" name="session_id" value="<?php echo $row['session_id']; ?>">
                <input type="file" name="certificate" required>
                <button type="submit" class="btn btn-primary btn-sm">Upload</button>
              </form>
          <?php } ?>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php include('commonfooter.php'); ?>

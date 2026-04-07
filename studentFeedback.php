<?php
include('studentHeader.php');
$student_id = $_SESSION['user_id'];
$session_id=$_GET['session_id'];

if(isset($_POST['register'])){
    $feedback = $_POST['feedback'];


    // get correct mentor_id for selected skill
    $mentor_id = $mentor_ids[$skill]; 

    $sql = "INSERT INTO `feedback` (student_id, session_id, comment) 
            VALUES ('$student_id', '$session_id', '$feedback')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Feedback submitted successfully!');</script>";
        echo "<script>window.location.href='stumySession.php';</script>";
    } else {
        echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
    }
}

?>

<div class="container mt-5">
  <h2>Feedback/Complaint</h2>
  <form action="" method="POST">
   
    <div class="mb-3">
      <label for="feedback" class="form-label">Your Feedback/Complaint</label>
      <textarea class="form-control" id="feedback" name="feedback" rows="4" required></textarea>
    </div>
    <button type="submit" name="register" class="btn btn-primary">Submit Feedback</button>
  </form>
</div>
<br><br>
<?php include('commonfooter.php'); ?>

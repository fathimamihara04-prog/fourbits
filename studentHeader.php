<?php
session_start();
include('connection.php');

$uid = $_SESSION['user_id'];

// ✅ Check if student is a mentor
$isMentor = false;
$checkMentor = "SELECT * FROM mentor WHERE student_id='$uid'";
$resMentor = mysqli_query($conn, $checkMentor);
if(mysqli_num_rows($resMentor) > 0){
    $isMentor = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Skill Space</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

<header id="header" class="header d-flex align-items-center sticky-top">
  <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

    <a href="studentHome.php" class="logo d-flex align-items-center">
      <h1 class="sitename">SKILL SPACE</h1>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="studentHome.php" class="active">Home</a></li>
        
        <li class="dropdown"><a href="#"><span>Assessments</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li><a href="studentTest.php">View Tests</a></li>
            <li><a href="studentApplication.php">Application History</a></li>
          </ul>
        </li>
        <!-- <li><a href="stuViewSession.php">View Sessions</a></li> -->
        <li class="dropdown"><a href="#"><span>Sessions</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li><a href="stuViewSession.php">View Sessions</a></li>
            <li><a href="stumySession.php">My Sessions</a></li>
          </ul>
        </li>
        <!-- <li><a href="studentViewFeedback.php">feedback</a></li> -->
        <?php if($isMentor){ ?>
          <li><a href="studentaddClass.php">Add Class</a></li>
        <?php } ?>

        <li><a href="login.php">Logout</a></li>
      </ul>
    </nav>

  </div>
</header>


  <main class="main">
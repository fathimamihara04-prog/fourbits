
 <?php
    if(isset($_GET['sid'])){
      $id=$_GET['id'];
      $u="UPDATE `session_applications`
          SET `status` = 'Completed'
          WHERE `id` = $id";
          echo $u;
      $e=mysqli_query($conn,$u);
      echo '<script>location.href = "studentViewReg.php";</script>';

      // header(("location: adminStudent.php"));
      if($e){
        echo"successfull";
        header(("location: studentViewReg.php"));
      }
      $f=mysqli_fetch_array($e);
      header(("location: studentViewReg.php"));
    }
  ?>
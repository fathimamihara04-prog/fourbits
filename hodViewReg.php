<?php
include('hodHeader.php');
// include('connection.php');

if(!isset($_GET['id'])){
    die("No assessment selected!");
}

$aid = $_GET['id']; // assessment id

// ✅ Fetch assessment details
$q = "SELECT * FROM assessment WHERE id='$aid'";
$assessment = mysqli_fetch_assoc(mysqli_query($conn, $q));

// ✅ Handle Make Mentor / Reject actions
if(isset($_GET['action']) && isset($_GET['student_id'])){
    $sid = $_GET['student_id'];
    $action = $_GET['action'];

    if($action == "mentor"){
        // Insert into mentor table if not already exists
        $skill = $assessment['skill'];
        $checkMentor = "SELECT * FROM mentor WHERE student_id='$sid' AND assessment_id='$aid'";
        $exists = mysqli_query($conn, $checkMentor);

        if(mysqli_num_rows($exists) == 0){
            $insert = "INSERT INTO mentor (student_id, assessment_id, skill) 
                       VALUES ('$sid', '$aid', '$skill')";
            mysqli_query($conn, $insert);
        }

        // Update status in assessmentreg
        mysqli_query($conn, "UPDATE assessmentreg 
                             SET status='Mentor' 
                             WHERE student_id='$sid' AND assessment_id='$aid'");
    }
    elseif($action == "reject"){
        mysqli_query($conn, "UPDATE assessmentreg 
                             SET status='Rejected' 
                             WHERE student_id='$sid' AND assessment_id='$aid'");
    }

    // Redirect to avoid resubmission on refresh
    echo "<script>window.location.href='hodViewReg.php?id=$aid';</script>";
    exit;
}

// ✅ Fetch students who applied
$sql = "SELECT s.id, s.name, s.email, r.status
        FROM assessmentreg r
        JOIN student s ON r.student_id = s.id
        WHERE r.assessment_id = '$aid'";
$res = mysqli_query($conn, $sql);
?>

<div class="container mt-5">
    <h2>Applicants for: <?php echo $assessment['title']; ?></h2>
    <p><strong>Skill:</strong> <?php echo $assessment['skill']; ?> | 
       <strong>Date:</strong> <?php echo $assessment['date']; ?></p>
    <hr>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($res) > 0){
                $i=1;
                while($row = mysqli_fetch_assoc($res)){ ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <?php if($row['status'] == 'Applied' ){ ?>
                            <?php if($row['status'] != 'Mentor'){ ?>
                                <a href="hodViewReg.php?id=<?php echo $aid; ?>&student_id=<?php echo $row['id']; ?>&action=mentor" 
                                   class="btn btn-success btn-sm">Make Mentor</a>
                            <?php } ?>
                            <?php if($row['status'] != 'Rejected'){ ?>
                                <a href="hodViewReg.php?id=<?php echo $aid; ?>&student_id=<?php echo $row['id']; ?>&action=reject" 
                                   class="btn btn-danger btn-sm">Reject</a>
                            <?php } ?>
                            <?php } ?>
                        </td>
                    </tr>
            <?php }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No students applied yet.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include('commonfooter.php'); ?>

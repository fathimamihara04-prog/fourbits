<?php
include('studentHeader.php');
// include('connection.php');

$uid = $_SESSION['user_id']; // logged-in student ID

// ✅ Fetch applied assessments by student
$sql = "SELECT a.title, a.skill, a.date, r.status
        FROM assessmentreg r
        JOIN assessment a ON r.assessment_id = a.id
        WHERE r.student_id = '$uid'";
$res = mysqli_query($conn, $sql);
?>

<div class="container mt-5">
    <h2>My Applications</h2>
    <p class="text-muted">Here are all the assessments you have applied for:</p>
    <hr>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Assessment Title</th>
                <th>Skill</th>
                <th>Test Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($res) > 0){
                $i=1;
                while($row = mysqli_fetch_assoc($res)){ ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['skill']; ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td>
                            <?php if($row['status'] == 'Applied'){ ?>
                                <span class="badge bg-primary">Applied</span>
                            <?php } elseif($row['status'] == 'Approved'){ ?>
                                <span class="badge bg-success">Approved</span>
                            <?php } elseif($row['status'] == 'Rejected'){ ?>
                                <span class="badge bg-danger">Rejected</span>
                            <?php } else { ?>
                                <span class="badge bg-secondary"><?php echo $row['status']; ?></span>
                            <?php } ?>
                        </td>
                    </tr>
            <?php }
            } else { ?>
                <tr>
                    <td colspan="5" class="text-center">You have not applied for any assessments yet.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include('commonfooter.php'); ?>

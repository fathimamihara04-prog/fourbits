<?php
include('studentHeader.php');

// Validate session_id
if(!isset($_GET['id'])){
    die("Invalid request! Missing session ID");
}

$session_id = intval($_GET['id']); // session.id (from session table)

// Get session details
$sessionQuery = "SELECT * FROM session WHERE id='$session_id'";
$sessionRes = mysqli_query($conn, $sessionQuery);
$session = mysqli_fetch_assoc($sessionRes);

// Mark application as Completed
if(isset($_GET['sid'])){
    $app_id = intval($_GET['sid']);  // session_applications.id
    $u = "UPDATE session_applications SET status = 'Completed' WHERE id = $app_id";
    $e = mysqli_query($conn, $u);
    
    if($e){
        echo "<script>alert('✅ Status updated successfully!');</script>";
    } else {
        echo "<script>alert('❌ Failed to update status');</script>";
    }

    // Redirect back to same session page (keep session id!)
    echo '<script>location.href = "studentViewReg.php?id='.$session_id.'";</script>';
    exit;
}

// Get all students registered for this session
$sql = "SELECT sr.*, s.name, s.email, s.phone
        FROM session_applications sr
        JOIN student s ON sr.student_id = s.id
        WHERE sr.session_id = '$session_id'";
$res = mysqli_query($conn, $sql);
?>

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded">
        <div class="card-header bg-primary text-white">
            <h4>Registered Students for: <?php echo $session['title']; ?></h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(mysqli_num_rows($res) > 0){
                    while($row = mysqli_fetch_assoc($res)){ ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><?php echo $row['applied_on']; ?></td>
                            <td>
                                <span class="badge bg-info"><?php echo $row['status']; ?></span> <br>
                                <!-- pass BOTH session.id and session_applications.id -->
                                 <?php if($row['status'] != 'Completed') { ?>
                                <a href="studentViewReg.php?id=<?php echo $session_id; ?>&sid=<?php echo $row['id']; ?>" 
                                   class="btn btn-success btn-sm mt-1">
                                   Mark as Completed
                                </a>
                                <?php } ?>
                            </td>
                        </tr>
                <?php } 
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No students registered yet.</td></tr>";
                }
                ?>
                </tbody>
            </table>
            <a href="studentaddClass.php" class="btn btn-secondary">Back to My Sessions</a>
        </div>
    </div>
</div>

<?php include('commonfooter.php'); ?>

<?php
include('studentHeader.php');

// Validate session_id
if(!isset($_GET['session_id'])){
    die("Invalid request! Missing session ID");
}

$session_id = intval($_GET['id']); // session.id (from session table)

// Get session details
$sessionQuery = "SELECT * FROM session WHERE id='$session_id'";
$sessionRes = mysqli_query($conn, $sessionQuery);
$session = mysqli_fetch_assoc($sessionRes);



// Get all students registered for this session
$sql = "SELECT sr.*, s.name, s.email, s.phone
        FROM feedback sr
        JOIN student s ON sr.student_id = s.id
        WHERE sr.session_id = '$session_id'";
$res = mysqli_query($conn, $sql);
?>

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded">
        <div class="card-header bg-primary text-white">
            <h4>Feedbacks for: <?php echo $session['title']; ?></h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Feedback/Review</th>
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
                            <td><?php echo $row['comment']; ?></td>
                            
                        </tr>
                <?php } 
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No feedbacks submitted yet.</td></tr>";
                }
                ?>
                </tbody>
            </table>
            <a href="studentaddClass.php" class="btn btn-secondary">Back to My Sessions</a>
        </div>
    </div>
</div>

<?php include('commonfooter.php'); ?>

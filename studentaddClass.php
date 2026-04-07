<?php
include('studentHeader.php');

$student_id = $_SESSION['user_id']; // logged in student id

// Fetch all mentor records for this student
$mentorQuery = "SELECT * FROM mentor WHERE student_id='$student_id'";
$mentorRes = mysqli_query($conn, $mentorQuery);

$skills = [];
$mentor_ids = [];

while($row = mysqli_fetch_assoc($mentorRes)){
    $mentor_ids[$row['skill']] = $row['id']; // map skill -> mentor_id
    $skills[] = $row['skill'];
}

// Handle form submission
if(isset($_POST['register'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $skill = $_POST['skill'];
    $date = $_POST['date'];
    $count = $_POST['studentCount'];

    // default status always "Accepting Applications"
    $status = "Accepting Applications";

    // get correct mentor_id for selected skill
    $mentor_id = $mentor_ids[$skill]; 

    $sql = "INSERT INTO session (mentor_id, skill, title, description, start_date, student_count, status) 
            VALUES ('$mentor_id', '$skill', '$title', '$desc', '$date', '$count', '$status')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Session created successfully!');</script>";
        echo "<script>window.location.href='studentaddClass.php';</script>";
    } else {
        echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
    }
}
?>

<!-- Session Creation Form -->
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded">
        <div class="card-header bg-primary text-white">
            <h4>Create New Session</h4>
        </div>
        <div class="card-body">
            <form method="POST">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Skill</label>
                        <select name="skill" class="form-control" required>
                            <option value="">-- Select Skill --</option>
                            <?php foreach($skills as $s){ ?>
                                <option value="<?php echo $s; ?>"><?php echo $s; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Session Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter session title" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Enter session description" required></textarea>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Max Students</label>
                        <input type="number" name="studentCount" class="form-control" min="1" required>
                    </div>
                </div>

                <!-- Removed status dropdown (handled in DB/PHP) -->

                <button type="submit" name="register" class="btn btn-success w-100">Create Session</button>
            </form>
        </div>
    </div>
</div>

<!-- Show sessions created by this student -->
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded">
        <div class="card-header bg-secondary text-white">
            <h4>My Posted Sessions</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Skill</th>
                        <th>Description</th>
                        <th>Start Date</th>
                        <th>Max Students</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sessionQuery = "SELECT * FROM session WHERE mentor_id IN (SELECT id FROM mentor WHERE student_id='$student_id') order by id desc";
                $sessionRes = mysqli_query($conn, $sessionQuery);

                if(mysqli_num_rows($sessionRes) > 0){
                    while($row = mysqli_fetch_assoc($sessionRes)){ ?>
                        <tr>
                            <td><?php echo $row['title']; ?></td>
                            <td><?php echo $row['skill']; ?></td>
                            <td><?php echo $row['description']; ?></td>
                            <td><?php echo $row['start_date']; ?></td>
                            <td><?php echo $row['student_count']; ?></td>
                            <td>
                                <!-- <span class="badge bg-info"><?php echo $row['status']; ?></span><br><br> -->
                                <a href="studentViewReg.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">View Registration</a>
                                <!-- <a href="studentViewFeedback.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">View Feedback</a> -->
                            </td>
                        </tr>
                <?php } 
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No sessions posted yet.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('commonfooter.php'); ?>

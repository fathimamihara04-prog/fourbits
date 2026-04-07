<?php
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['certificate'])) {
    $student_id = intval($_POST['student_id']);
    $session_id = intval($_POST['session_id']);

    // Create directory if not exists
    $uploadDir = "uploads/certificates/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // File details
    $fileName = time() . "_" . basename($_FILES['certificate']['name']);
    $targetFile = $uploadDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Allowed file types
    $allowedTypes = ['jpg','jpeg','png','pdf'];

    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES['certificate']['tmp_name'], $targetFile)) {
            
            // Insert or update certificate record
            $check = mysqli_query($conn, "SELECT id FROM certificate WHERE student_id='$student_id' AND session_id='$session_id'");
            
            if (mysqli_num_rows($check) > 0) {
                // Update if already exists
                $row = mysqli_fetch_assoc($check);
                $cert_id = $row['id'];
                $sql = "UPDATE certificate SET file_path='$targetFile', uploaded_on=NOW() WHERE id='$cert_id'";
            } else {
                // Insert new record
                $sql = "INSERT INTO certificate (student_id, session_id, file_path, uploaded_on) 
                        VALUES ('$student_id','$session_id','$targetFile',NOW())";
            }

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('✅ Certificate uploaded successfully'); window.location.href='adminCertificates.php';</script>";
            } else {
                echo "Database Error: " . mysqli_error($conn);
            }
        } else {
            echo "⚠️ Error uploading file.";
        }
    } else {
        echo "⚠️ Invalid file type. Only JPG, JPEG, PNG, PDF allowed.";
    }
} else {
    echo "⚠️ No file uploaded.";
}
?>

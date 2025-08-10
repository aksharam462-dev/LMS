<?php
include 'db_connection.php';

session_start(); // Start the session to access session variables

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["file"])) {
    $assignmentId = $_POST['assignment_id'];
    $file_name = $_FILES['file']['name'];
    $file_temp = $_FILES['file']['tmp_name'];
    $file_destination = "uploads/" . $file_name;

    // Use the logged-in student's name (assuming you store it in a session variable)
    $student_name = $_SESSION['student_name']; // Update 'student_name' to your session variable name

    if (move_uploaded_file($file_temp, $file_destination)) {
        $sql = "INSERT INTO submissions (assignment_id, student_name, submission_path) VALUES ('$assignmentId', '$student_name', '$file_destination')";
        if ($conn->query($sql) === TRUE) {
            echo "File uploaded successfully.";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Failed to upload file.";
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>

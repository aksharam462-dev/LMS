<?php
// Include database connection
include 'db_connection.php';

// Collect form data
$register_number = $_POST['register_number'];
$student_name = $_POST['student_name'];
$subject = $_POST['subject'];
$year_of_admission = $_POST['year_of_admission'];
$batch_number = $_POST['batch_number'];
$gender = $_POST['gender'];

// Update student details in the database
$sql = "UPDATE addstudents SET student_name='$student_name', subject='$subject', year_of_admission='$year_of_admission', batch_number='$batch_number', gender='$gender' WHERE register_number='$register_number'";

if ($conn->query($sql) === TRUE) {
    // Redirect back to the View Students page
    header("Location: view_students.php");
    exit();
} else {
    echo "Error updating student details: " . $conn->error;
}

// Close the database connection
$conn->close();
?>

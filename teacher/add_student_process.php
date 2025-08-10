<?php
// Include database connection
include 'db_connection.php';

session_start();
 // Assuming this file contains the database connection code

if (!isset($_SESSION['teacher_name'])) {
    // Redirect to login page if teacher name is not set in session
    header("Location: userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// The rest of your profile page code goes here


// Collect form data
$student_name = $_POST['student_name'];
$subject = $_POST['subject'];
$register_number = $_POST['register_number'];
$year_of_admission = $_POST['year_of_admission'];
$batch_number = $_POST['batch_number'];
$gender = $_POST['gender'];

// Insert student details into the database
$sql = "INSERT INTO addstudents (student_name, subject, register_number, year_of_admission, batch_number, gender)
        VALUES ('$student_name', '$subject', '$register_number', '$year_of_admission', '$batch_number', '$gender')";

if ($conn->query($sql) === TRUE) {
    // Redirect to profile.php
    header("Location: add_student.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the database connection
$conn->close();
?>

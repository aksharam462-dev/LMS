<?php
// Include database connection
include 'db_connection.php';

session_start();
include 'db_connection.php'; // Assuming this file contains the database connection code

if (!isset($_SESSION['teacher_name'])) {
    // Redirect to login page if teacher name is not set in session
    header("Location:userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// The rest of your profile page code goes here


// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve subject name from form data
    $name = $_POST['name'];

    // Insert subject into the database
    $sql = "INSERT INTO subjects (name) VALUES ('$name')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to manage subjects page after adding subject
        header("Location: manage_subjects.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close database connection
$conn->close();
?>

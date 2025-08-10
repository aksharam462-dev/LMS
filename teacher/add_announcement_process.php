<?php
// Include database connection
include 'db_connection.php';

session_start();
include 'db_connection.php'; // Assuming this file contains the database connection code

if (!isset($_SESSION['teacher_name'])) {
    // Redirect to login page if teacher name is not set in session
    header("Location: userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// The rest of your profile page code goes here


// Collect form data
$title = $_POST['title'];
$description = $_POST['description'];

// Insert announcement into the database
$sql = "INSERT INTO announcements (title, description) VALUES ('$title', '$description')";

if ($conn->query($sql) === TRUE) {
    // Redirect back to the Announcements page
    header("Location: announcements.php");
    exit();
} else {
    echo "Error adding announcement: " . $conn->error;
}

// Close the database connection
$conn->close();
?>

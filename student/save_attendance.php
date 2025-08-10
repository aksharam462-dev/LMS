<?php
// Include database connection
include 'db_connection.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name']; // Assuming you have a form field for student's name
    $register_number = $_POST['register_number']; // Assuming you have a form field for student's register number
    $subject = $_GET['subject']; // Assuming subject is passed through the URL

    // SQL query to insert attendance data into the database
    $sql = "INSERT INTO attendance (name, register_number, subject) VALUES ('$name', '$register_number', '$subject')";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        // If insertion successful, redirect back to the attendance page
        header("Location: attendance.php?subject=" . urlencode($subject));
        exit();
    } else {
        // If insertion fails, display error message
        echo "Error saving attendance: " . $conn->error;
    }
} else {
    echo "Invalid request";
}

// Close the database connection
$conn->close();
?>

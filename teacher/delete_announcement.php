<?php
// Include database connection
include 'db_connection.php';

// Collect form data
$announcement_id = $_POST['announcement_id'];

// Delete announcement from the database
$sql = "DELETE FROM announcements WHERE id='$announcement_id'";

if ($conn->query($sql) === TRUE) {
    // Redirect back to the Announcements page
    header("Location: announcements.php");
    exit();
} else {
    echo "Error deleting announcement: " . $conn->error;
}

// Close the database connection
$conn->close();
?>

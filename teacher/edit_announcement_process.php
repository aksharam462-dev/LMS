<?php
// Include database connection
include 'db_connection.php';

// Check if form data is set
if (isset($_POST['announcement_id'], $_POST['title'], $_POST['description'])) {
    // Collect form data
    $announcement_id = $_POST['announcement_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    // Prepare update statement
    $stmt = $conn->prepare("UPDATE announcements SET title=?, description=? WHERE id=?");
    // Bind parameters
    $stmt->bind_param("ssi", $title, $description, $announcement_id);

    // Execute the update statement
    if ($stmt->execute()) {
        // Redirect back to the Announcements page
        header("Location: announcements.php");
        exit();
    } else {
        echo "Error updating announcement: " . $conn->error;
    }

    // Close the prepared statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>

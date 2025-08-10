<?php
// Include database connection
include 'db_connection.php';

// Check if subject ID is provided and is a valid integer
if (isset($_POST['subject_id']) && is_numeric($_POST['subject_id'])) {
    $id = $_POST['subject_id'];

    // Proceed to delete the subject
    $deleteSubjectSql = "DELETE FROM subjects WHERE subject_id = $id";
    if ($conn->query($deleteSubjectSql) === TRUE) {
        // Return a success message
        echo "Subject deleted successfully";
    } else {
        // Return an error message for subject deletion
        echo "Error deleting subject: " . $conn->error;
    }
} else {
    // Return an error message for invalid subject ID
    echo "Invalid subject ID";
}

// Close database connection
$conn->close();
?>



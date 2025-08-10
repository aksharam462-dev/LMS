<?php
include 'db_connection.php';

// Check if quiz ID is provided
if (!isset($_POST['quiz_id'])) {
    die("Quiz ID not provided.");
}

$quizId = $_POST['quiz_id'];

// Delete the quiz from the database
$sql = "DELETE FROM quizzes WHERE id = '$quizId'";
if ($conn->query($sql) === TRUE) {
    // Delete associated questions as well
    $sql = "DELETE FROM quiz_questions WHERE quiz_id = '$quizId'";
    $conn->query($sql);

    echo "Quiz deleted successfully.";
} else {
    echo "Error deleting quiz: " . $conn->error;
}

$conn->close();
?>

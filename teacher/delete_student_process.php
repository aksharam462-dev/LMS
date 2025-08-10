<?php
// Include database connection
include 'db_connection.php';

// Check if register number is provided
if(isset($_POST['register_number'])) {
    $register_number = $_POST['register_number'];

    if(isset($_POST['delete'])) {
        // Delete student from the database
        $sql = "DELETE FROM addstudents WHERE register_number = '$register_number'";
        
        if($conn->query($sql) === TRUE) {
            header("Location: delete_student.php"); // Redirect back to delete student page after deletion
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif(isset($_POST['edit'])) {
        // Redirect to the edit student page with the register number
        header("Location: edit_student.php?register_number=$register_number");
        exit();
    } else {
        echo "No action specified.";
    }
} else {
    echo "Register number not provided.";
}

// Close the database connection
$conn->close();
?>



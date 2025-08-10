<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Teacher</title>
    <style>
        /* Your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f2f5;
        }

        .container {
            width: 500px;
            border: 2px solid #90b2d2;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h1 {
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
        }

        input, select {
            padding: 5px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Teacher</h1>
        <form method="post">
            <label for="teacher_id">Teacher ID:</label>
            <input type="text" id="teacher_id" name="teacher_id" required>

            <label for="teacher_name">Teacher Name:</label>
            <input type="text" id="teacher_name" name="teacher_name" required>

            <label for="subject">Subject:</label>
            <input type="text" id="subject" name="subject" required>

            <input type="submit" value="Add Teacher">
            <a href="./manage_teachers.php">Back to Manage Teacher</a>
        </form>
    </div>
</body>
</html>

<?php
include 'db_connection.php'; // Include database connection

session_start();

// Check if session variable and cookie exist
if (!isset($_SESSION['admin_username']) || !isset($_COOKIE['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $teacher_id = $_POST['teacher_id'];
    $teacher_name = $_POST['teacher_name'];
    $subject = $_POST['subject'];

    // Insert new teacher into the database
    $sql = "INSERT INTO add_teacher (teacher_id, teacher_name, subject) VALUES ('$teacher_id', '$teacher_name', '$subject')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Teacher added successfully.');</script>";
    } else {
        echo "Error adding teacher: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>

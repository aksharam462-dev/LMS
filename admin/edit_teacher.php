<?php
include 'db_connection.php'; // Include database connection
session_start();

// Check if session variable and cookie exist
if (!isset($_SESSION['admin_username']) || !isset($_COOKIE['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $id = $_POST['id'];
    $teacher_id = $_POST['teacher_id'];
    $teacher_name = $_POST['teacher_name'];
    $subject = $_POST['subject'];

    // Update teacher data in the database
    $sql = "UPDATE add_teacher SET teacher_id='$teacher_id', teacher_name='$teacher_name', subject='$subject' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        // Redirect to delete_teacher.php after successful update
        header("Location: delete_teacher.php?id=$id");
        exit();
    } else {
        echo "Error updating teacher: " . $conn->error;
    }
}

// Retrieve teacher information based on ID from URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM add_teacher WHERE id=$id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Edit Teacher</title>
            <style>
                /* Your CSS styles here */
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f0f2f5;
                    margin: 0;
                    padding: 0;
                }

                .container {
                    width: 50%;
                    margin: 50px auto;
                    padding: 20px;
                    background-color: #fff;
                    border-radius: 5px;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                }

                h1 {
                    text-align: center;
                    margin-bottom: 20px;
                }

                form {
                    width: 80%;
                    margin: 0 auto;
                }

                label {
                    display: block;
                    margin-bottom: 5px;
                }

                input[type="text"],
                input[type="submit"] {
                    width: 100%;
                    padding: 8px;
                    margin-bottom: 10px;
                    box-sizing: border-box;
                }

                input[type="submit"] {
                    background-color: #3498db;
                    color: #fff;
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
                <h1>Edit Teacher</h1>
                <form method="post">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <label for="teacher_id">Teacher ID:</label>
                    <input type="text" id="teacher_id" name="teacher_id" value="<?php echo $row['teacher_id']; ?>" required><br>

                    <label for="teacher_name">Teacher Name:</label>
                    <input type="text" id="teacher_name" name="teacher_name" value="<?php echo $row['teacher_name']; ?>" required><br>

                    <label for="subject">Subject:</label>
                    <input type="text" id="subject" name="subject" value="<?php echo $row['subject']; ?>" required><br>

                    <input type="submit" value="Save">
                </form>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "Teacher not found.";
    }
}

// Close the database connection
$conn->close();
?>


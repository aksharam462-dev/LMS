<?php
include 'db_connection.php';

session_start();

if (!isset($_SESSION['teacher_name'])) {
    header("Location: userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// Include the database connection

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $assignmentName = $_POST['assignmentName'];
    $description = $_POST['description'];
    $dueDate = $_POST['dueDate'];
    $subjectId = $_POST['subjectId']; // Assuming subjectId is posted as a hidden field

    // Insert assignment into database
    $sql = "INSERT INTO assignments (subject_id, name, description, due_date) 
            VALUES ('$subjectId', '$assignmentName', '$description', '$dueDate')";
    if ($conn->query($sql) === TRUE) {
        echo "Assignment created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Assignment</title>
    <style>
        body, h1, h2, h3, p, ul, ol, li, form, label, input, textarea, a {
            margin: 0;
            padding: 0;
            border: 0;
            outline: none;
            font-size: 100%;
            vertical-align: baseline;
            background: transparent;
            text-decoration: none;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
            background-color: #f9f9f9;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
            display: inline-block;
            width: 100%;
            text-align: center;
            text-transform: uppercase;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        .error-message {
            color: #c0392b;
            margin-top: 5px;
        }

        nav {
            text-align: center;
            margin-top: 20px;
        }

        nav a {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        nav a:hover {
            background-color: #2980b9;
        }
        .header {background-color: #3498db
            ;
            color: white;
            text-align: center;
            padding: 1em;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        h1 {
            margin: 0;
            font-size: 24px;
        }

        .logo-container {
            width: 100%;
            text-align: center;
        }

        .logo-img {
            width: 5%;
            height: auto;
            display: inline-block;
        }

        /* Navigation bar styles */
        .navbar {
            background-color:#3498db ;
            overflow: hidden;
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
        }

        .navbar a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }

        .logout {
            float: right;
        }

    </style>
</head>
<body>
   
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
            </div>
            <h1>Create Assignment</h1>
        </div>
        <div class="navbar">
            <a href="teahome.php"><i class="fas fa-home"></i>Home</a>
            <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
        </div>
        
        <form id="assignmentForm" action="" method="post">
            <label for="assignmentName">Assignment Name:</label>
            <input type="text" id="assignmentName" name="assignmentName" required><br>
            
            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="4" required></textarea><br>
            
            <label for="dueDate">Due Date:</label>
            <input type="date" id="dueDate" name="dueDate" required><br>

            <?php
            // Include the subject_id in a hidden input field for submission
            $subjectId = isset($_GET['subject_id']) ? $_GET['subject_id'] : '';
            echo "<input type='hidden' name='subjectId' value='$subjectId'>";
            ?>

            <input type="submit" value="Create Assignment">
        </form>
    </div>
    
</body>
</html>

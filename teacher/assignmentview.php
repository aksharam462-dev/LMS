
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignments</title>
    <style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f8f9fa; /* Light gray background */
    
}


ul {
    list-style-type: none;
    padding: 10px;

}

li {
    margin-bottom: 20px;
    padding: 20px;
    background-color: #ffffff; /* White background */
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Soft shadow */
    border: 1px solid black;
}

strong {
    font-weight: bold;
}

a {
    color: #007bff; /* Blue color for links */
    text-decoration: none;
}

a:hover {
    text-decoration: underline; /* Underline on hover */
}

.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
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
            <h1>Assignments</h1>
        </div>
        <div class="navbar">
            <a href="teahome.php"><i class="fas fa-home"></i>Home</a>
            <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
        </div>
        
   
    <br><br>
    <?php
include 'db_connection.php';

session_start();

if (!isset($_SESSION['teacher_name'])) {
    header("Location:userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// Include the database connection

// Check if subject_id is provided in the URL
if(isset($_GET['subject_id'])) {
    $subjectId = $_GET['subject_id'];

    // Fetch assignments for the subject
    $sql = "SELECT assignment_id, name, description, due_date 
            FROM assignments
            WHERE subject_id = '$subjectId'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Display the assignments
        echo "<ul>";
        while($row = $result->fetch_assoc()) {
            echo "<li><strong>Assignment:</strong> {$row['name']}<br><strong>Description:</strong> {$row['description']}<br><strong>Due Date:</strong> {$row['due_date']}<br>";

            // Fetch submissions for this assignment
          
            $assignmentId = $row['assignment_id'];
            $submissionSql = "SELECT student_name, submission_path, submission_time FROM submissions WHERE assignment_id = '$assignmentId'";
            $submissionResult = $conn->query($submissionSql);

            if ($submissionResult && $submissionResult->num_rows > 0) {
                echo "<strong>Student Submissions:</strong><ul>";
                while($submissionRow = $submissionResult->fetch_assoc()) {
                    echo "<li><strong>Student Name:</strong> {$submissionRow['student_name']}<br>";
                    echo "<strong>Submission Time:</strong> {$submissionRow['submission_time']}<br>";
                    echo "<strong>Submitted Assignment:</strong> <a href='{$submissionRow['submission_path']}'>View Submission</a><br>";
                }
                echo "</ul>";
            } else {
                echo "<strong>No submissions yet.</strong>";
            }
            echo "</li>";
        }
        echo "</ul>";
    } else {
        echo "No assignments found for Subject $subjectId.";
    }
} else {
    echo "Subject ID not provided.";
}

$conn->close();
?>

</body>
</html>

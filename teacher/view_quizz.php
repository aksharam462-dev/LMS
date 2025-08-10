<?php
include 'db_connection.php';

session_start();

if (!isset($_SESSION['teacher_name'])) {
    header("Location: userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// Include the database connection

// Check if quiz ID is provided
if (!isset($_GET['quiz_id'])) {
    die("Quiz ID not provided.");
}

$quizId = $_GET['quiz_id'];

// Fetch quiz name
$sqlQuiz = "SELECT name FROM quizzes WHERE id = '$quizId'";
$resultQuiz = $conn->query($sqlQuiz);

if (!$resultQuiz) {
    die("Error fetching quiz name: " . $conn->error);
}

$quiz = $resultQuiz->fetch_assoc();

if (!$quiz) {
    die("Quiz not found.");
}

// Fetch submitted students and their answers
$sqlSubmittedStudents = "SELECT student_name, GROUP_CONCAT(answer SEPARATOR '\n') AS answers FROM student_answers WHERE quiz_id = '$quizId' GROUP BY student_name";
$resultSubmittedStudents = $conn->query($sqlSubmittedStudents);

if (!$resultSubmittedStudents) {
    die("Error fetching submitted students: " . $conn->error);
}

$submittedStudents = $resultSubmittedStudents->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Quiz: <?php echo $quiz['name']; ?></title>
    <style>
        /* Reset default margin and padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        /* Page container */
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 15px;
            border: 2px solid blue;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Heading styles */
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* Student list styles */
        .student-list {
            margin-top: 20px;
        }

        .student-list h2 {
            margin-bottom: 10px;
        }

        .student-list ul {
            list-style-type: none;
            padding: 0;
        }

        .student-list li {
            margin-bottom: 5px;
            cursor: pointer; /* Make student names clickable */
            color: blue; /* Change text color to indicate clickable */
        }

        .student-list li:hover {
            text-decoration: underline; /* Underline on hover */
        }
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

        /* Home and Logout symbol styles */
        .fas {
            margin-right: 5px;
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
    </style>
</head>
<body>
<div class="container">
<div class="header">
    <div class="logo-container">
        <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
    </div>
    <h1>Submitted Students for Quiz: <?php echo $quiz['name']; ?></h1>
    <div class="navbar">
            <a href="teahome.php"><i class="fas fa-home"></i>Home</a>
            <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
           
        </div>
   
    <div class="student-list">
        <h2>Submitted Students:</h2>
        <ul>
            <?php foreach ($submittedStudents as $student): ?>
                <li><a href="student_answers.php?student_name=<?php echo urlencode($student['student_name']); ?>&answers=<?php echo urlencode($student['answers']); ?>"><?php echo $student['student_name']; ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
</body>
</html>





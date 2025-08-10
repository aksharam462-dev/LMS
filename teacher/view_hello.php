<?php
include 'db_connection.php';

session_start();

if (!isset($_SESSION['teacher_name'])) {
    header("Location: userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// Include the database connection

// Check if subject ID is provided
if (!isset($_GET['subject_id'])) {
    die("Subject ID not provided.");
}

$subjectId = $_GET['subject_id'];

// Fetch subject name
$sqlSubject = "SELECT name FROM subjects WHERE subject_id = '$subjectId'";
$resultSubject = $conn->query($sqlSubject);

if (!$resultSubject) {
    die("Error fetching subject name: " . $conn->error);
}

$subject = $resultSubject->fetch_assoc();

if (!$subject) {
    die("Subject not found.");
}

// Fetch quizzes for the subject
$sqlQuizzes = "SELECT * FROM quizzes WHERE subject_id = '$subjectId'";
$resultQuizzes = $conn->query($sqlQuizzes);

if (!$resultQuizzes) {
    die("Error fetching quizzes: " . $conn->error);
}

$quizzes = $resultQuizzes->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Quizzes</title>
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
.logo-container {
            width: 100%;
            text-align: center;
        }

        .logo-img {
            width: 5%;
            height: auto;
            display: inline-block;
        }

/* Heading styles */
h1 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

/* Quiz table styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px; /* Add some space between heading and table */
}

th, td {
    padding: 12px; /* Increased padding */
    border-bottom: 1px solid #ddd;
    text-align: left;
}

th:last-child, td:last-child {
    text-align: center;
}

th {
    background-color: #f0f2f5;
}

tr:hover {
    background-color: #f9f9f9;
}

/* Trash icon styles */
.trash-icon {
    color: red;
    cursor: pointer;
    margin-left: 10px;
}

.trash-icon:hover {
    text-decoration: underline;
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
    </style>
</head>
<body>
<div class="container">
<div class="header">
    <div class="logo-container">
        <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
    </div>
    <h1>Quizzes for Subject: <?php echo $subject['name']; ?></h1>
    <div class="navbar">
            <a href="teahome.php"><i class="fas fa-home"></i>Home</a>
            <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
           
        </div>
   
    <table>
        <thead>
            <tr>
                <th>Quiz Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($quizzes as $quiz): ?>
                <tr>
                    <td><a href="view_quizz.php?quiz_id=<?php echo $quiz['id']; ?>"><?php echo $quiz['name']; ?></a></td>
                    <td><span class="trash-icon" onclick="deleteQuiz(<?php echo $quiz['id']; ?>)">🗑️</span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


    <script>
        function deleteQuiz(quizId) {
            if (confirm("Are you sure you want to delete this quiz?")) {
                // Send an AJAX request to delete the quiz
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "delete_quiz.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        // Reload the page after deleting the quiz
                        window.location.reload();
                    }
                };
                xhr.send("quiz_id=" + quizId);
            }
        }
    </script>
</body>
</html>





<?php
include 'db_connection.php';

session_start();

// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['student_name'])) {
    header("Location: student_login.php");
    exit();
}

// Assuming you have a variable $subject_id that contains the subject ID
$subject_id = isset($_GET['subject_id']) ? $_GET['subject_id'] : '';

// Fetch quizzes available for the selected subject
$sql = "SELECT * FROM quizzes WHERE subject_id = '$subject_id'";
$result = $conn->query($sql);
$quizzes = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            border: 2px solid #007bff; /* Blue border */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
        }

        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        li {
            margin-bottom: 15px;
            background-color: #f0f0f0;
            border-radius: 8px;
            padding: 15px;
            border: 2px solid #007bff; /* Blue border */
            transition: transform 0.3s, box-shadow 0.3s;
        }

        li:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        a {
            color: #333;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Available Quizzes</h1>
        <br><br>
        <ul>
            <?php foreach ($quizzes as $quiz): ?>
                <li>
                    <a href="attend_quiz.php?id=<?php echo $quiz['id']; ?>"><?php echo $quiz['name']; ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
        <br><br>
    </div>
</body>
</html>

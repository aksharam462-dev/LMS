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
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden; /* Ensure child elements don't extend beyond container */
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin-bottom: 10px;
            color: #007bff;
        }

        .navbar {
            text-align: center;
            margin-bottom: 20px;
        }

        .navbar a {
            padding: 10px 20px;
            margin: 0 10px;
            color: #fff;
            background-color: #007bff;
            border-radius: 5px;
            text-decoration: none;
        }

        .navbar a:hover {
            background-color: #0056b3;
        }

        .quiz-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .quiz-item {
            margin-bottom: 20px;
            padding: 20px;
            border-radius: 8px;
            background-color: #f0f0f0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .quiz-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.1);
        }

        .quiz-title {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .quiz-description {
            color: #666;
        }

        .quiz-link {
            color: #333;
            text-decoration: none;
            font-weight: bold;
        }

        .quiz-link:hover {
            text-decoration: underline;
        }

        .background-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://www.transparenttextures.com/patterns/purty-wood.png');
            opacity: 0.1;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="background-pattern"></div>
        <div class="header">
            <h1>Available Quizzes</h1>
        </div>
        <div class="navbar">
            <a href="student_home.php">Home</a>
            <a href="logout.php">Logout</a>
            <a href="javascript:history.back()">Back</a>
        </div>
        <br><br>
        <ul class="quiz-list">
        <?php foreach ($quizzes as $quiz): ?>
    <li class="quiz-item">
        <div class="quiz-title"><?php echo $quiz['name']; ?></div>
        <?php if (isset($quiz['description'])): ?>
            <div class="quiz-description"><?php echo $quiz['description']; ?></div>
        <?php endif; ?>
        <a class="quiz-link" href="attend_quiz.php?id=<?php echo $quiz['id']; ?>">Start Quiz</a>
    </li>
<?php endforeach; ?>

        </ul>
    </div>
</body>
</html>




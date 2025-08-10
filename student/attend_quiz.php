<?php
include 'db_connection.php';

session_start();


// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['student_name'])) {
    header("Location: student_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $quizId = $_POST['quiz_id'];
    $studentName = $_SESSION['student_name']; // Get student name from session
    // Loop through submitted answers and store them in the database
    foreach ($_POST['answers'] as $questionId => $answer) {
        $sql = "INSERT INTO student_answers (quiz_id, student_name, question_id, answer) VALUES ('$quizId', '$studentName', '$questionId', '$answer')";
        $conn->query($sql);
    }
    echo "<p>Your answers have been submitted successfully.</p>";
    header("refresh:1;url=subject_page.php");
    exit(); // Prevent the form from being shown again after submission
}

// Fetch quiz details
$quizId = $_GET['id'];
$sql = "SELECT * FROM quizzes WHERE id = '$quizId'";
$result = $conn->query($sql);
$quiz = $result->fetch_assoc();

if (!$quiz) {
    die("Quiz not found.");
}

// Fetch quiz questions and options
$sql = "SELECT * FROM quiz_questions WHERE quiz_id = '$quizId'";
$result = $conn->query($sql);
$questions = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attend Quiz - <?php echo $quiz['name']; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo-img {
            width: 100px;
            height: auto;
        }

        .navigation {
            display: flex;
            gap: 10px;
        }

        .navigation a {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .navigation a:hover {
            background-color: #0056b3;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
        }

        form {
            margin-top: 20px;
        }

        .question {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f0f0f0;
        }

        .question p {
            margin-bottom: 10px;
            font-size: 18px;
            color: #333;
        }

        .options label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="radio"] {
            margin-right: 10px;
            cursor: pointer;
        }

        input[type="submit"] {
            display: block;
            width: 100%;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
            <div class="navigation">
                <a href="student_home.php">Home</a>
                <a href="logout.php">Logout</a>
                <a href="javascript:history.back()">Back</a>
            </div>
        </div>
        <h1><?php echo $quiz['name']; ?></h1>
        <form method="post" action="">
            <input type="hidden" name="quiz_id" value="<?php echo $quizId; ?>">
            <?php foreach ($questions as $question): ?>
                <div class="question">
                    <p><?php echo $question['question']; ?></p>
                    <div class="options">
                        <label>
                            <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="1">
                            <?php echo $question['option1']; ?>
                        </label>
                        <label>
                            <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="2">
                            <?php echo $question['option2']; ?>
                        </label>
                        <label>
                            <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="3">
                            <?php echo $question['option3']; ?>
                        </label>
                        <label>
                            <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="4">
                            <?php echo $question['option4']; ?>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
            <input type="submit" value="Submit Answers">
        </form>
    </div>
</body>
</html>

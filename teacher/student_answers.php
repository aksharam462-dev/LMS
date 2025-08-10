<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Answers</title>
    <style>
        /* Your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 15px;
            border: 2px solid blue;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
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
    </style>
</head>
<body>
<div class="container">
<?php
include 'db_connection.php';

session_start();

if (!isset($_SESSION['teacher_name'])) {
    header("Location: userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// Include the database connection

// Retrieve student name from URL parameter
$studentName = $_GET['student_name'];

// Fetch quiz ID from the student_answers table
$sqlQuizId = "SELECT DISTINCT quiz_id FROM student_answers WHERE student_name = '$studentName'";
$resultQuizId = $conn->query($sqlQuizId);

if (!$resultQuizId) {
    die("Error fetching quiz ID: " . $conn->error);
}

$row = $resultQuizId->fetch_assoc();
$quizId = $row['quiz_id'];

// Fetch correct answers from the quiz_questions table
$sqlCorrectAnswers = "SELECT id, correct_answer FROM quiz_questions WHERE quiz_id = '$quizId'";
$resultCorrectAnswers = $conn->query($sqlCorrectAnswers);

if (!$resultCorrectAnswers) {
    die("Error fetching correct answers: " . $conn->error);
}

$correctAnswers = [];
while ($row = $resultCorrectAnswers->fetch_assoc()) {
    $correctAnswers[$row['id']] = $row['correct_answer'];
}

// Fetch student's answers from the student_answers table
$sqlStudentAnswers = "SELECT question_id, answer FROM student_answers WHERE quiz_id = '$quizId' AND student_name = '$studentName'";
$resultStudentAnswers = $conn->query($sqlStudentAnswers);

if (!$resultStudentAnswers) {
    die("Error fetching student's answers: " . $conn->error);
}

$studentAnswers = [];
while ($row = $resultStudentAnswers->fetch_assoc()) {
    $studentAnswers[$row['question_id']] = $row['answer'];
}

// Calculate total score
$totalQuestions = count($correctAnswers);
$correctCount = 0;
foreach ($correctAnswers as $questionId => $correctAnswer) {
    if (isset($studentAnswers[$questionId]) && $studentAnswers[$questionId] === $correctAnswer) {
        $correctCount++;
    }
}

// Display student name, quiz ID, and total score
echo "<h1>Quiz Results</h1>";

echo "<p>Total Score: $correctCount / $totalQuestions</p>";

// Display detailed question-wise results
echo "<h2>Question-wise Results</h2>";
echo "<table>";
echo "<thead><tr><th>Question Number</th><th>Submitted Answer</th><th>Correct Answer</th><th>Result</th></tr></thead>";
echo "<tbody>";
$questionNumber = 1;
foreach ($correctAnswers as $questionId => $correctAnswer) {
    $submittedAnswer = isset($studentAnswers[$questionId]) ? $studentAnswers[$questionId] : '-';
    $isCorrect = ($submittedAnswer === $correctAnswer) ? 'Correct' : 'Incorrect';
    echo "<tr><td>$questionNumber</td><td>$submittedAnswer</td><td>$correctAnswer</td><td>$isCorrect</td></tr>";
    $questionNumber++;
}
echo "</tbody>";
echo "</table>";

$conn->close();
?>

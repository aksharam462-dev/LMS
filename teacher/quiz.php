<?php 

session_start();

if (!isset($_SESSION['teacher_name'])) {
    header("Location: userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// Include the database connection

include 'db_connection.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $quizName = $_POST['quizName'];
    $subjectId = $_POST['subjectId'];
    $questions = $_POST['questions'];

    // Insert quiz data into the database
    $sql = "INSERT INTO quizzes (name, subject_id) VALUES ('$quizName', '$subjectId')";
    if ($conn->query($sql) === TRUE) {
        // Retrieve the ID of the newly inserted quiz
        $quizId = $conn->insert_id;

        // Insert questions into the database
        foreach ($questions as $question) {
            $questionText = $question['question'];
            $option1 = $question['option1'];
            $option2 = $question['option2'];
            $option3 = $question['option3'];
            $option4 = $question['option4'];
            $correctAnswer = $question['correctAnswer'];

            $sql = "INSERT INTO quiz_questions (quiz_id, question, option1, option2, option3, option4, correct_answer) 
                    VALUES ('$quizId', '$questionText', '$option1', '$option2', '$option3', '$option4', '$correctAnswer')";
            if (!$conn->query($sql)) {
                echo "Error inserting question: " . $conn->error;
                exit;
            }
        }

        echo "Quiz created successfully.";
    } else {
        echo "Error creating quiz: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Quiz</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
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
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border: 2px solid #3498db; /* Blue border */
        }

        /* Heading styles */
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* Form styles */
        form {
            margin-top: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        fieldset {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 10px 20px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            display: block;
            margin: 20px auto;
        }

        button:hover {
            background-color: #2980b9;
        }

        .question {
            margin-bottom: 20px;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 4px;
        }

        .question label {
            display: inline-block;
            width: 20%;
            margin-right: 2%;
            text-align: right;
        }

        .question input[type="text"],
        .question select {
            width: 75%;
        }

        /* Link styles */
        a {
            color: #3498db;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            text-align: center;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Navbar styles */
        .navbar {
            text-align: center;
            margin-top: 20px;
        }

        .navbar a {
            color: #3498db;
            text-decoration: none;
            margin: 0 10px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1>Create Quiz</h1>
            <a href="teahome.php"><i class="fas fa-home"></i> Home</a>
            <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <?php
            // Fetch the subject ID from the URL parameter
            $subjectId = $_GET['subject_id'];
        ?>

        <form method="post" action="quiz.php?subject_id=<?php echo $subjectId; ?>">
            <label for="quizName">Quiz Name:</label>
            <input type="text" id="quizName" name="quizName" required>
            
            <!-- Hidden field to submit the subject ID -->
            <input type="hidden" name="subjectId" value="<?php echo $subjectId; ?>">

            <fieldset>
                <legend>Questions</legend>
                <label for="numQuestions">Number of Questions:</label>
                <input type="number" id="numQuestions" name="numQuestions" min="1" required>
                <button type="button" onclick="generateQuestionForms()">Generate Questions</button>
                <div id="questionsContainer"></div>
            </fieldset>
            <button type="submit">Create Quiz</button>
        </form>
        
    </div>

    <script>
        function generateQuestionForms() {
            const numQuestions = document.getElementById('numQuestions').value;
            const questionsContainer = document.getElementById('questionsContainer');
            questionsContainer.innerHTML = '';

            for (let i = 1; i <= numQuestions; i++) {
                const questionTemplate = `
                    <div class="question">
                        <label for="question">Question ${i}:</label>
                        <input type="text" name="questions[${i}][question]" required>
                        <label for="option1">Option 1:</label>
                        <input type="text" name="questions[${i}][option1]" required>
                        <label for="option2">Option 2:</label>
                        <input type="text" name="questions[${i}][option2]" required>
                        <label for="option3">Option 3:</label>
                        <input type="text" name="questions[${i}][option3]" required>
                        <label for="option4">Option 4:</label>
                        <input type="text" name="questions[${i}][option4]" required>
                        <label for="correctAnswer">Correct Answer:</label>
                        <select name="questions[${i}][correctAnswer]" required>
                            <option value="1">Option 1</option>
                            <option value="2">Option 2</option>
                            <option value="3">Option 3</option>
                            <option value="4">Option 4</option>
                        </select>
                    </div>
                `;
                questionsContainer.innerHTML += questionTemplate;
            }
        }
    </script>
</body>
</html>

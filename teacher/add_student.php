<?php
session_start();

if (!isset($_SESSION['teacher_name'])) {
    header("Location: userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// Include the database connection
include 'db_connection.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f2f5;
        }

        .container {
            width: 500px;
            border: 2px solid #90b2d2;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .header {
            background-color: #3498db;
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
            margin-bottom: 20px;
        }

        .logo-img {
            width: 5%;
            height: auto;
            display: inline-block;
        }

        .content {
            padding-top: 20px;
        }

        p {
            margin: 10px 0;
        }

        footer {
            text-align: center;
            padding: 10px;
            background-color: #3498db;
            color: white;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            margin-top: 20px;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        input[type="text"], input[type="radio"] {
            width: calc(100% - 20px);
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="radio"] {
            width: auto;
            margin-bottom: 5px;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }
        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
            </div>
            <h1>Add Student</h1>
        </div>
        <div class="content">
            <form action="add_student_process.php" method="POST">
                <label for="student_name">Student Name:</label>
                <input type="text" id="student_name" name="student_name" required>
                
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" required>

                <label for="register_number">Register Number:</label>
                <input type="text" id="register_number" name="register_number" required>

                <label for="year_of_admission">Year of Admission:</label>
                <input type="text" id="year_of_admission" name="year_of_admission" required>

                <label for="batch_number">Batch Number:</label>
                <input type="text" id="batch_number" name="batch_number" required>

                <label>Gender:</label>
                <div>
                    <input type="radio" id="male" name="gender" value="male" required>
                    <label for="male">Male</label>
                </div>
                <div>
                    <input type="radio" id="female" name="gender" value="female" required>
                    <label for="female">Female</label>
                </div>

                <input type="submit" value="Add Student">
            </form>
        </div>
        
    <div style="text-align: center; margin-top: 20px;">
        <a class="back-button" href="manage_students.html">Back to Manage Students</a>
    </div>
        <footer>
            <p>&copy; 2024 LMS. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>


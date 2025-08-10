
<?php
 include 'db_connection.php';
session_start();

// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['student_name'])) {
    header("Location: student_login.php");
    exit();
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($_GET['subject']) ? htmlspecialchars($_GET['subject']) : 'Subject Page'; ?></title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa; /* Light gray background */
            color: #333; /* Dark text color */
        }

        nav {
            background-color: #007bff; /* Blue background for the navigation bar */
            color: #fff; /* Light text color */
            padding: 10px;
            text-align: center;
        }

        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        nav ul li {
            display: inline;
            margin-right: 20px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s; /* Smooth color transition on hover */
        }

        nav ul li a:hover {
            color: #0056b3; /* Darker blue color on hover */
        }

        .container {
            width: 80%;
            margin: 20px auto;
            text-align: center;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        .header {
            background-color: #fff;
            color: #007bff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .header p {
            margin: 0;
        }

        .box-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}

.box {
    flex: 0 0 calc(50% - 20px);
    margin-bottom: 20px;
    border: 2px solid #007bff; /* Blue border */
    background-color: #fff;
    color: #007bff;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.3s;
    box-sizing: border-box; /* Include padding and border in the element's total width and height */
}

.box:hover {
    background-color: #f0f0f0;
    transform: translateY(-5px);
}

.box a {
    color: #007bff;
    text-decoration: none;
}

.box a:hover {
    text-decoration: underline;
}


        .button {
            display: inline-block;
            padding: 10px 20px;
            margin-bottom: 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #0056b3;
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
    <!-- Navigation bar -->
 
    <!-- Main content -->
    
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
            </div>
            
        </div>
        <div class="navbar">
            <a href="student_home.php"><i class="fas fa-home"></i>Home</a>
            <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
        </div>
       
        <div class="header">
            <p>Welcome to the <?php echo isset($_GET['subject']) ? htmlspecialchars($_GET['subject']) : 'Subject'; ?> Page. Here, you can access various resources and tools related to your Skill.</p>
        </div>
        <div class="box-container">
            <div class="box">
                <i class="fas fa-question-circle fa-3x"></i>
                <a href="quizz.php?subject_id=<?php echo urlencode($_GET['subject_id']); ?>">Quizzes</a>
            </div>
            <div class="box">
                <i class="far fa-calendar-alt fa-3x"></i>
                <a href="attendance.php?subject_id=<?php echo urlencode($_GET['subject_id']); ?>">Attendance</a>
            </div>
            <div class="box">
                <i class="far fa-file-alt fa-3x"></i>
                <a href="studymaterial.php?subject_id=<?php echo urlencode($_GET['subject_id']); ?>">Study Material</a>
            </div>
            <div class="box">
                <i class="far fa-edit fa-3x"></i>
                <a href="assignment.php?subject_id=<?php echo urlencode($_GET['subject_id']); ?>">Assignments</a>
            </div>
        </div>
    </div>
</body>
</html>


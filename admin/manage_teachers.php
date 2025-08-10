<?php
session_start();

// Check if session variable and cookie exist
if (!isset($_SESSION['admin_username']) || !isset($_COOKIE['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Teachers</title>
    <style>
        /* Reset CSS */
        body, h1, h2, h3, p, ul, li {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f6f6f6;
            color: #333333;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        header {
            text-align: center;
            margin-bottom: 20px;
        }

        header img {
            width: 150px;
            height: auto;
        }

        /* Navigation */
        nav {
            text-align: center;
            margin-bottom: 20px;
        }

        nav a {
            color: #3498db;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* Section */
        .section-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        .section-box {
            width: 30%;
            margin: 20px;
            padding: 30px;
            background-color: #ffffff;
            border: 2px solid #3498db; /* Border added */
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .section-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .section-title {
            margin-bottom: 20px;
            font-size: 22px;
            color: #3498db;
        }

        .section-box a {
            display: block;
            margin-top: 20px;
            background-color: #3498db;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .section-box a:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <img src="../images/JIPMER_Logo.png" alt="logo">
        </header>

        <nav>
            <a href="./admin_home.php">Teacher Home</a>
            <a href="./admin_profile.php">Profile</a>
        </nav>

        <div class="section-container">
            <div class="section-box">
                <h3 class="section-title">Add Teacher</h3>
                <a href="./add_teacher.php">Go to Add Teacher</a>
            </div>
            <div class="section-box">
                <h3 class="section-title">Delete Teacher</h3>
                <a href="./delete_teacher.php">Go to Delete Teacher</a>
            </div>
            <div class="section-box">
                <h3 class="section-title"> View Teacher</h3>
                <a href="./view_teacher.php">Go to View Teacher</a>
            </div>
        </div>
    </div>
</body>
</html>



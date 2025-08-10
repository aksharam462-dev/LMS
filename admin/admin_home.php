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
    <title>Admin Home</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f6f6f6;
            color: #333333;
        }

        header, nav, footer {
            background-color: #3498db;
            color: white;
            text-align: center;
            padding: 1em;
            border-bottom: 2px solid #2980b9;
        }

        nav {
            margin-bottom: 20px;
        }

        nav a {
            text-decoration: none;
            color: white;
            margin: 0 10px;
        }

        .logo-container {
            width: 100%;
            text-align: center;
        }

        .logo-img {
            width: 100px;
            height: auto;
            display: inline-block;
        }

        .sky-section {
            background: linear-gradient(to bottom, #87ceeb 0%, #ffffff 100%);
            border: 2px solid #90b2d2;
            padding: 20px;
            margin: 20px auto;
            max-width: 800px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            margin-top: 0;
        }

        .section-link {
            display: inline-block;
            margin: 10px;
            padding: 5px 10px;
            border-radius: 5px;
            background-color: #3498db;
            color: white;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo-container">
            <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
        </div>
        <h1>Welcome, Admin!</h1>
    </header>

    <nav>
        <a href="../index.html">&#127968; Home</a>
        <a href="./admin_profile.php" style="text-decoration: none; color: #fff; display: inline-block; padding: 5px;">
            <i class="fas fa-user fa-lg" style="color: #fff;"></i>&nbsp;Profile
        </a>
        <a href="logout.php" style="text-decoration: none; color: #fff; display: inline-block; padding: 5px;">
    <i class="fas fa-sign-out-alt fa-lg" style="color: #fff;"></i>&nbsp;Logout
</a>

        <a href="announcment.php">&#128276; Announcements</a>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="sky-section">
                    <h2>Student Directory</h2>
                    <a class="section-link" href="manage_students.php">View Students Details</a>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="sky-section">
                    <h2>Teacher Directory</h2>
                    <a class="section-link" href="manage_teachers.php"> Manage Teachers</a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 LMS. All rights reserved.</p>
    </footer>
</body>
</html>



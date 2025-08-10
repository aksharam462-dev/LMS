<?php
session_start();

// Check if the student is not logged in, redirect to login page
if (!isset($_SESSION['student_name'])) {
    header("Location: student_login.php");
    exit();
}

// Ensure $student_name is defined either from the session or as a default value
$student_name = isset($_SESSION['student_name']) ? $_SESSION['student_name'] : 'Guest';

// Database connection (Consider it is properly secured and abstracted)
include 'db_connection.php';

// Retrieve subjects from the database
$subjects = [];
$sql = "SELECT * FROM subjects";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
}

// Retrieve announcements for students from the database
$student_announcements = [];
$sql_student = "SELECT announcement FROM admin_announcements WHERE type='student'";
$result_student = $conn->query($sql_student);

if ($result_student && $result_student->num_rows > 0) {
    while ($row_student = $result_student->fetch_assoc()) {
        $student_announcements[] = $row_student["announcement"];
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f6f6f6;
            color: #333333;
        }
        .header {
            background-color: #3498db;
            color: white;
            text-align: center;
            padding: 1em;
            border-bottom: 2px solid #2980b9;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1002;
        }
        .logo-container {
            text-align: center;
        }
        .logo-img {
            width: 5%;
            height: auto;
            display: inline-block;
        }
        .menu-btn {
            position: absolute;
            top: 1.2em;
            left: 10px;
            font-size: 30px;
            cursor: pointer;
            color: white;
        }
        .account-nav {
            background-color: #3498db;
            color: white;
            padding: 0.5em 0;
            text-align: right;
            position: fixed;
            width: 100%;
            top: 90px;
            z-index: 1001;
        }
        .account-nav .student-name {
            float: right;
            margin-right: 10px;
            padding: 8px;
            font-size: 16px;
        }
        .account-nav .links {
            margin-right: 10px;
            padding: 8px;
            cursor: pointer;
        }
        .sidenav {
            height: 100%;
            width: 250px;
            position: fixed;
            z-index: 1000;
            top: 0;
            left: -250px;
            background-color: #3498db;
            overflow-x: hidden;
            padding-top: 60px;
            transition: left 0.5s;
        }
        .sidenav a {
            padding: 10px 15px;
            text-decoration: none;
            font-size: 20px;
            color: white;
            display: block;
            transition: color 0.3s;
        }
        .sidenav a:hover {
            color: #f1f1f1;
        }
        .sidenav .closebtn {
            position: absolute;
            top: 0;
            right: 25px;
            font-size: 36px;
            margin-left: 50px;
        }
        main {
            padding: 20px;
            margin-top: 150px;
            transition: margin-left 0.5s;
        }
        .section-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            padding: 20px;
        }
        .subject-button {
            display: inline-block;
            margin: 10px;
            padding: 15px;
            border: 2px solid #007bff; /* Blue border */
            border-radius: 10px; /* Rounded corners */
            color: #333; /* Dark text color */
            text-decoration: none;
            transition: transform 0.3s, border-color 0.3s, color 0.3s;
            text-align: center;
            font-weight: bold; /* Bolder font weight for subject names */
            width: 200px; 
            height: 100px;/* Set a fixed width for the boxes */
            background-color: #ffffff;
            cursor: pointer;
            font-size: 20px; /* Increase font size for bigger appearance */
        }
        .subject-button:hover {
            transform: translateY(-5px); /* Move the box up slightly on hover */
            border-color: #0056b3; /* Darker blue border on hover */
            color: #0056b3; /* Darker blue text color on hover */
        }
        .scrolling-announcement {
            background-color: #b1b5b5; /* Light background color */
            color: #202020; /* Dark text color */
            padding: 10px;
            margin-bottom: 20px;
            overflow: hidden;
            white-space: nowrap;
        }
        .scrolling-announcement p {
            display: inline-block;
            margin: 0;
            animation: marquee 10s linear infinite;
        }
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo-container">
            <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
        </div>
        <i class="fas fa-bars menu-btn" onclick="toggleNav()"></i>
    </header>
    <div class="account-nav">
        <span class="student-name">Welcome, <?php echo htmlspecialchars($student_name); ?></span>
        <i class="fas fa-user-circle profile-icon links" onclick="location.href='./student_profile.php'"></i>
        <i class="fas fa-power-off logout links" onclick="location.href='logout.php'"></i>
    </div>
    <br><br>
    <div id="mySidenav" class="sidenav">
        <br><br><br><br>
        <a href="javascript:void(0)" class="closebtn" onclick="toggleNav()">&times;</a>
        <a href="../index.html">Home</a>
        <a href="./student_home.php">Subjects</a>
        <a href="./announcement.php">Announcements</a>
    </div>

    <main>
    <div class="scrolling-announcement">
            <?php if (!empty($student_announcements)): ?>
                <marquee>
                    <?php foreach ($student_announcements as $announcement): ?>
                        <?= htmlspecialchars($announcement) ?> 
                    <?php endforeach; ?>
                </marquee>
            <?php else: ?>
                <p>No announcements</p>
            <?php endif; ?>
        </div>
        <div class="section-container">
            <!-- Loop through subjects and create buttons -->
            <?php foreach ($subjects as $subject): ?>
                <button class="subject-button" onclick="location.href='subject_page.php?subject_id=<?= urlencode($subject['subject_id']) ?>'">
                    <?= htmlspecialchars($subject['name']) ?>
                </button>
            <?php endforeach; ?>
        </div>
       
    </main>

    <script>
        function toggleNav() {
            var sidenav = document.getElementById("mySidenav");
            if (sidenav.style.left === "0px") {
                sidenav.style.left = "-250px";
            } else {
                sidenav.style.left = "0px";
            }
        }
    </script>
</body>
</html>



<?php
session_start();
include 'db_connection.php'; // Assuming this file contains the database connection code

if (!isset($_SESSION['teacher_name'])) {
    // Redirect to login page if teacher name is not set in session
    header("Location: userlogin.php");
    exit();
}
$teacher_name = $_SESSION['teacher_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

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
            margin-bottom: 10px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 10px;
            padding: 5px 10px;
            border-radius: 5px;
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

        .section-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
            margin: 0 auto;
            max-width: 1200px;
        }

        .card {
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .section-title {
            margin-bottom: 10px;
            font-size: 18px;
            color: #3498db;
            text-align: center;
        }

        .card p {
            margin: 0;
            flex-grow: 1;
        }

        .card a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
        }

        .card a:hover {
            text-decoration: underline;
        }
        .scrolling-announcement {
            background-color: #b1b5b5;
            color: #202020;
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
            0% { transform: translateX(-100%); } /* Start from left */
            100% { transform: translateX(100%); } /* End at right */
        }
    </style>
</head>
<body>
    <header>
        <div class="logo-container">
            <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
        </div>
        <h1>Welcome, <?php echo $teacher_name; ?></h1>
    </header>
    <nav>
        <a href="teahome.php"><i class="fas fa-home"></i>&nbsp;Home</a>
        <a href="profile.php"><i class="fas fa-user"></i>&nbsp;Profile</a>
        <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i>&nbsp;Logout</a>
    </nav>

    <main>
        <div class="scrolling-announcement">
            <?php
            $sql = "SELECT announcement FROM admin_announcements WHERE type='teacher'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<p>";
                while($row = $result->fetch_assoc()) {
                    echo $row["announcement"] . " . ";
                }
                echo "</p>";
            } else {
                echo "<p>No announcements</p>";
            }
            ?>
        </div>

        <div class="section-container">
            <div class="card">
                <h3 class="section-title">Manage Students</h3>
                <a href="./manage_students.php">Go to Student Management</a>
            </div>
            <div class="card">
                <h3 class="section-title">Manage Subjects</h3>
                <a href="./manage_subjects.php">Go to Subject Management</a>
            </div>
            <div class="card">
                <h3 class="section-title">Announcements</h3>
                <a href="./announcements.php">Make Announcements</a>
            </div>
            <div class="card">
                <h3 class="section-title">Student Performance Analytics</h3>
                <a href="./analytics.html">View Analytics</a>
            </div>
        </div>
    </main>
    <br><br><br><br>
    <footer>
        <p>&copy; 2024 LMS. All rights reserved.</p>
    </footer>
</body>
</html>

<?php
$conn->close();
?>

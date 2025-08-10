<?php
session_start();
include 'db_connection.php'; // Assuming this file contains the database connection code

if (isset($_SESSION['teacher_name'])) {
    $teacher_name = $_SESSION['teacher_name'];
} else {
    // Redirect to login page if teacher name is not set in session
    header("Location: userlogin.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Home</title>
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
            border: 1px solid #030303;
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

/* Updated section container to display sections in a left-to-right layout */
/* Updated section container to center sections horizontally */
.section-container {
    display: flex;
    justify-content: center; /* Center items horizontally */
    align-items: flex-start; /* Align items at the start of the cross axis */
    flex-wrap: wrap;
    padding: 20px;
    margin: 0 auto; /* Center container horizontally */
    max-width: 1200px; /* Limit container width */
}


/* Updated section box styles */
/* Updated section box styles */
.section-box {
    width: calc(25% - 20px); /* Set width to 25% minus margin */
    margin: 30px;
    padding: 40px;
    border: 3px solid #000000;
    background-color: #ffffff;
    border-radius: 9px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease-in-out;
}


.section-box:hover {
    transform: scale(1.05);
}


        .section-title {
            margin-bottom: 10px;
            font-size: 18px;
            color: #3498db;
        }

        .quick-links {
            text-align: center;
            margin-top: 20px;
        }

        .quick-links a {
            display: inline-block;
            margin: 0 10px;
            color: #3498db;
            text-decoration: none;
        }

        .quick-links a:hover {
            text-decoration: underline;
        }

        /* Updated dashboard heading with a new heading */
        .dashboard-heading {
            background-color: #2980b9; /* Blue background color */
            color: white; /* White text color */
            padding: 20px;
            font-size: 28px; /* Larger font size */
            font-weight: bold; /* Bold font weight */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            width: 800px; /* Fit to content */
            text-align: center; /* Align text to the center */
            margin: auto; /* Center horizontally */
        }

        /* Updated scrolling announcement */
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
    <header>
        <div class="logo-container">
            <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
        </div>
        <h1>Welcome, <?php echo $teacher_name; ?></h1>
    </header>

    <nav>
        <a href="../index.html">Home</a>
        <a href="./profile.php">Profile</a>
        <a href="./manage_students.html">Manage Students</a>
        <a href="./manage_subjects.php">Manage Subjects</a>
        <!-- Add more links as needed -->
    </nav>
   
    <main>
        <div class="dashboard-heading">
            <h2 style="color:white;">Welcome to Your Dashboard</h2>
        </div>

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
            <div class="section-box">
                <h3 class="section-title">Profile</h3>
                <p>View and update your profile information.</p>
                <a href="./profile.php">Go to Profile</a>
            </div>
            <div class="section-box">
                <h3 class="section-title">Manage Students</h3>
                <p>Add, remove, and manage your students.</p>
                <a href="./manage_students.html">Go to Student Management</a>
            </div>
            <div class="section-box">
                <h3 class="section-title">Manage Subjects</h3>
                <p>Add, remove, and manage subjects for teaching.</p>
                <a href="./manage_subjects.php">Go to Subject Management</a>
            </div>
            <div class="section-box">
                <h3 class="section-title">Announcements</h3>
                <p>Post important updates or announcements for your students.</p>
                <a href="./announcements.php">View Announcements</a>
            </div>
            <div class="section-box">
                <h3 class="section-title">Student Performance Analytics</h3>
                <p>Track and analyze student performance to provide personalized feedback and support.</p>
                <a href="./analytics.html">View Analytics</a>
            </div>
        </div>
  

    </main>

    <footer>
        <p>&copy; 2024 LMS. All rights reserved.</p>
    </footer>
</body>
</html>

<?php
$conn->close();
?>
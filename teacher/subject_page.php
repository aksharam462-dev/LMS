<?php
// Include database connection
include 'db_connection.php';

session_start();

if (!isset($_SESSION['teacher_name'])) {
    header("Location: userlogin.php");
    exit();
}

$teacher_name = $_SESSION['teacher_name'];
// Include the database connection

// Retrieve subject information based on subject ID
if(isset($_GET['subject_id'])) {
    $subject_id = $_GET['subject_id'];

    $sql = "SELECT * FROM subjects WHERE subject_id='$subject_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $subject_name = $row['name'];
        // You can retrieve other subject information as needed
    } else {
        echo "Subject not found.";
        exit;
    }
} else {
    echo "Subject ID not provided.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $subject_name; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Your CSS styles */
        /* ... */
       

        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 700px;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f6f6f6;
            color: #333;
        }

        .container {
            color:#3498db;
            max-width: 1200px;
            width: 80%;
          
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #3498db; /* Add border to heading */
            padding-bottom: 10px; /* Add padding to separate border from text */
        }

        nav {
            text-align: center;
            margin-bottom: 20px;
        }
    


        nav a {
            color: #3498db;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
            border: 2px solid #3498db; /* Add border to home button */
            padding: 5px 10px; /* Add padding to home button */
            border-radius: 5px; /* Add border-radius for button */
        }

        nav a:hover {
            text-decoration: underline;
        }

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
        .header {background-color: #3498db
            ;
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

        /* Home and Logout symbol styles */
        .fas {
            margin-right: 5px;
        }
        .section-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between; /* Distribute cards evenly */
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.card {
    width: calc(30% - 20px); /* Adjust width as needed */
    margin-bottom: 20px;
    padding: 20px;
    background-color: #ffffff;
    border: 1px solid #3498db;
    border-radius: 5px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease-in-out;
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

.card a {
    display: block;
    text-align: center;
    color: #3498db;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
}

.card a:hover {
    color: #2980b9;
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
    <h1><?php echo $subject_name; ?></h1>
    <div class="navbar">
            <a href="teahome.php"><i class="fas fa-home"></i>Home</a>
            <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
            <a href="manage_subjects.php" onclick="window.history.back();"><i class="fas fa-arrow-left"></i> Back</a>
        </div>


</div>

<div class="section-container">
    <div class="card">
        <h3 class="section-title">Quiz Making</h3>
        <a href="./quiz.php?subject_id=<?php echo $subject_id; ?>" onclick="openQuiz()">Start Quiz</a>
    </div>
    <div class="card">
        <h3 class="section-title">View Answers</h3>
        <a href="./view_hello.php?subject_id=<?php echo $subject_id; ?>" onclick="openQuiz()">View Quiz</a>
    </div>
    <div class="card">
        <h3 class="section-title">Attendance Viewing</h3>
        <a href="./Attendance.php?subject_id=<?php echo $subject_id; ?>" onclick="openAttendance()">View Attendance</a>
    </div>
    
    <div class="card">
        <h3 class="section-title">Assignment Making</h3>
        <a href="./assignment.php?subject_id=<?php echo $subject_id; ?>" onclick="openAssignment()">Make Assignment</a>
    </div>
    <div class="card">
        <h3 class="section-title">Upload StudyMaterial</h3>
        <a href="./StudyMaterial.php?subject_id=<?php echo $subject_id; ?>" onclick="openNotes()">Upload Notes</a>
    </div>
    <div class="card">
        <h3 class="section-title">Assignment View</h3>
        <a href="./assignmentview.php?subject_id=<?php echo $subject_id; ?>" onclick="openNotes()">Student Assignment</a>
    </div>
</div>

    <script>
        // Event handlers
        function openQuiz() {
            // Add code to open quiz page
            alert("Opening Quiz Page...");
        }

        function openAttendance() {
            // Add code to open attendance page
            alert("Opening Attendance Page...");
        }

        function openAssignment() {
            // Add code to open assignment page
            alert("Opening Assignment Page...");
        }
        function openNotes() {
            // Add code to open quiz page
            alert("Opening Note Page...");
        }
    </script>
</body>
</html>

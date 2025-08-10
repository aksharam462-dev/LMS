<?php
session_start(); // Start the session

// Include database connection
include 'db_connection.php';



// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['student_name'])) {
    header("Location: student_login.php");
    exit();
}

// Get the subject ID from the URL parameter
$subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;

// Fetch the student's name from the session
$student_name = isset($_SESSION['student_name']) ? $_SESSION['student_name'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process the attendance form submission
    $register_number = $_POST['register_number'];
    $attendance = $_POST['attendance'];

    // Save the attendance record to the database
    $date_marked = date('Y-m-d'); // Get the current date

    $sql = "INSERT INTO attendance_records (subject_id, student_name, register_number, attendance_status, date_marked) 
            VALUES ('$subject_id', '$student_name', '$register_number', '$attendance', '$date_marked')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Attendance recorded successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
        }

        form {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #fff;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #333;
        }

        input[type="text"],
        select {
            width: calc(100% - 22px); /* Adjusting for border width */
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            width: 80px;
            height: auto;
        }

        .navigation {
            text-align: center;
            margin-top: 20px;
        }

        .navigation a {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .navigation a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="../images/JIPMER_Logo.png" alt="Logo">
        </div>
        <div class="navigation">
            <a href="home.php">Home</a>
            <a href="logout.php">Logout</a>
            <a href="javascript:history.back()">Back</a>
        </div>
        <h1>Mark Attendance</h1>
        <form action="attendance.php?subject_id=<?php echo $subject_id; ?>" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $student_name; ?>" readonly><br><br>

            <label for="register_number">Register Number:</label>
            <input type="text" id="register_number" name="register_number" required><br>
            <label for="attendance">Attendance:</label>
            <select id="attendance" name="attendance" required>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
            </select><br>
            <input type="submit" value="Submit Attendance">
        </form>
       
    </div>
</body>
</html>

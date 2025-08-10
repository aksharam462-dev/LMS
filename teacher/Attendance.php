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
include 'db_connection.php'; 

// Get the subject ID from the URL parameter
$subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;

// Retrieve distinct dates for which attendance is marked for the subject
$sql_dates = "SELECT DISTINCT date_marked FROM attendance_records WHERE subject_id = $subject_id";
$result_dates = $conn->query($sql_dates);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance</title>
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
        }

        /* Header styles */
        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        /* Logo styles */
        .logo-img {
            width: 100px;
            height: auto;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        /* Button styles */
        .back-btn {
            background-color: #3498db;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: #2980b9;
        }

        /* Emoji styles */
        .emoji {
            font-size: 40px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img class="logo-img" src="../images/JIPMER_Logo.png" alt="JIPMER Logo">
            <h1>View Attendance</h1>
        </div>
        <?php
        if ($result_dates->num_rows > 0) {
            while($row_date = $result_dates->fetch_assoc()) {
                $date_marked = date('d-m-Y', strtotime($row_date['date_marked']));
                echo "<h2>Attendance for Date: $date_marked</h2>";
                
                // Retrieve attendance records for the subject and date
                $sql_attendance = "SELECT * FROM attendance_records WHERE subject_id = $subject_id AND date_marked = '{$row_date['date_marked']}'";
                $result_attendance = $conn->query($sql_attendance);

                if ($result_attendance->num_rows > 0) {
                    echo "<table>
                            <tr>
                                <th>Student Name</th>
                                <th>Register Number</th>
                                <th>Attendance Status</th>
                                <th>Date Marked</th>
                            </tr>";
                    while($row = $result_attendance->fetch_assoc()) {
                        echo "<tr>
                                <td>".$row['student_name']."</td>
                                <td>".$row['register_number']."</td>
                                <td>".$row['attendance_status']."</td>
                                <td>".$row['date_marked']."</td>
                            </tr>";
                    }
                    echo "</table>";
                } else {
                    // Display a message if there are no attendance records for the date
                    echo "<p>No attendance records found for this date.</p>";
                    echo "<p class='emoji'>😞</p>";
                }
            }
        } else {
            // Display a message if there are no attendance records
            echo "<p>No attendance records found for this subject.</p>";
            echo "<p class='emoji'>😞</p>";
        }
        ?>
        <a href="teahome.php" class="back-btn">Back</a>
    </div>
</body>
</html>




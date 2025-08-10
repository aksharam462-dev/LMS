<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <style>
        /* Reset default margin and padding */
        body, h1, h2, p, ul {
            margin: 0;
            padding: 0;
        }

        /* Set up a modern sans-serif font */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            line-height: 1.6;
        }

        /* Container for the page */
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            position: relative; /* Needed for positioning the button */
        }

        /* Heading styles */
        h1, h2 {
            color: #333;
            margin-bottom: 20px;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #3498db;
            color: #fff;
        }

        /* Alternate row background color */
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* Hover effect */
        tr:hover {
            background-color: #e5e5e5;
        }

        /* Back button */
        .back-button {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .back-button a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .back-button a:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-button">
            <a href="manage_students.html">Back to Manage Students</a>
        </div>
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
        
        // Retrieve student data from the database
        $sql = "SELECT * FROM addstudents";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Output student data in a table
            echo "<h2>Student Details</h2>";
            echo "<table>";
            echo "<tr><th>Student Name</th><th>Subject</th><th>Register Number</th><th>Year of Admission</th><th>Batch Number</th><th>Gender</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["student_name"] . "</td>";
                echo "<td>" . $row["subject"] . "</td>";
                echo "<td>" . $row["register_number"] . "</td>";
                echo "<td>" . $row["year_of_admission"] . "</td>";
                echo "<td>" . $row["batch_number"] . "</td>";
                echo "<td>" . $row["gender"] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No student data available.";
        }

        // Close the database connection
        $conn->close();
        ?>
    </div>
</body>
</html>


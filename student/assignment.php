<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignments</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e3f2fd; /* Light blue background */
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 800px;
            background-color: #fff;
            padding: 20px;
            margin-top: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            width: 100%;
            background-color: #64b5f6; /* Light blue shade */
            padding: 10px 20px;
            color: white;
            border-radius: 8px 8px 0 0;
        }

        .navbar a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            margin: 0 10px;
            display: flex;
            align-items: center;
        }

        .navbar a span {
            font-size: 20px;
            margin-right: 5px;
        }

        .navbar a:hover {
            color: #bbdefb; /* Lighter blue shade on hover */
        }

        h1 {
            text-align: center;
            color: #1976d2; /* Darker blue */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 16px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #1976d2; /* Darker blue */
            color: white;
        }

        .assignment-row {
            background-color: #f9f9f9;
            transition: background-color 0.3s;
        }

        .assignment-row:hover {
            background-color: #e3f2fd; /* Slightly darker blue on hover */
        }

        form {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            border: 2px dashed #1976d2; /* Blue dashed border */
            padding: 20px;
            border-radius: 8px;
            background-color: #e3f2fd; /* Light blue background */
        }

        input[type="file"] {
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #fff; /* White background */
        }

        input[type="submit"] {
            background-color: #1976d2; /* Blue color for submit button */
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #1565c0; /* Darker blue color on hover */
        }

        .no-assignments {
            text-align: center;
            font-size: 18px;
            color: #777;
        }
        
        .logo-img {
            width: 80px;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="navbar">
    <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
        <a href="student_home.php"><span>&#8962;</span> Home</a> <!-- Home symbol -->
        <a href="student_login.php"><span>&#128274;</span> Logout</a> <!-- Lock symbol for logout -->
        <a href="javascript:history.back()"><span>&#8592;</span> Back</a> <!-- Left arrow symbol for back -->
    </div>

    <div class="container">
        <h1>Assignments</h1>
        <?php
        include 'db_connection.php';

        session_start();

        // Check if the user is not logged in, redirect to login page
        if (!isset($_SESSION['student_name'])) {
            header("Location: student_login.php");
            exit();
        }

        // Check if subject_id is provided in the URL
        if(isset($_GET['subject_id'])) {
            $subjectId = $_GET['subject_id'];

            // Fetch assignments for the subject
            $sql = "SELECT * FROM assignments WHERE subject_id = '$subjectId'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                // Display the assignments in a table
                echo "<table>";
                echo "<tr><th>Name</th><th>Description</th><th>Submission</th></tr>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr class='assignment-row'>";
                    echo "<td>{$row['name']}</td>";
                    echo "<td>{$row['description']}</td>";
                    echo "<td><form action='submit_assignment.php' method='post' enctype='multipart/form-data'><input type='hidden' name='assignment_id' value='{$row['assignment_id']}'><input type='hidden' name='submission_date' value='".date("Y-m-d H:i:s")."'><input type='file' name='file'><br><input type='submit' value='Submit'></form></td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='no-assignments'>There are no assignments for this subject.</div>";
            }
        } else {
            echo "<div class='no-assignments'>Subject ID not provided.</div>";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
    <style>
        /* Your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #f6f6f6;
            color: #333333;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #3498db; /* Blue border */
        }

        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        .button-container {
            text-align: center;
        }

        .button-container button {
            margin: 10px;
            padding: 10px 20px;
            border: 2px solid #3498db; /* Blue border */
            border-radius: 5px;
            cursor: pointer;
            background-color: transparent; /* Transparent background */
            color: #3498db; /* Blue text color */
            transition: background-color 0.3s, color 0.3s;
        }

        .button-container button.delete {
            background-color: #ff6347;
            color: white;
        }

        .button-container button.edit {
            background-color: #3498db;
            color: white;
        }

        .button-container button:hover {
            background-color: #3498db;
            color: white;
        }

        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Delete Student</h1>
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
        
        // Fetch all student records from the database
        $sql = "SELECT * FROM addstudents";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Display student records in a table
            echo "<table>";
            echo "<tr><th>Register Number</th><th>Student Name</th><th>Subject</th><th>Year of Admission</th><th>Batch Number</th><th>Gender</th><th>Action</th></tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["register_number"] . "</td>";
                echo "<td>" . $row["student_name"] . "</td>";
                echo "<td>" . $row["subject"] . "</td>";
                echo "<td>" . $row["year_of_admission"] . "</td>";
                echo "<td>" . $row["batch_number"] . "</td>";
                echo "<td>" . $row["gender"] . "</td>";
                echo '<td class="button-container">';
                echo '<form action="delete_student_process.php" method="POST">';
                echo '<input type="hidden" name="register_number" value="' . $row["register_number"] . '">';
                echo '<button type="submit" name="delete" class="delete">Delete</button>';
                echo '<button type="submit" name="edit" class="edit">Edit</button>';
                echo '</form>';
                echo '</td>';
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No student records found.";
        }

        // Close the database connection
        $conn->close();
        ?>
        <div style="text-align: center; margin-top: 20px;">
            <a class="back-button" href="manage_students.html">Back to Manage Students</a>
        </div>
    </div>
</body>
</html>






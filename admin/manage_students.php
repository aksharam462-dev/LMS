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
    text-align: center; /* Center align the content */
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
    border: 10px solid blue;/* Add outer border to the table */
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    border-right: 1px solid #ddd; /* Add right border to cells */
}

th {
    background-color: #3498db;
    color: #fff;
    border-top: 1px solid #ddd; /* Add top border to header cells */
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
    margin-top: 20px; /* Add some space above the button */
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
       
        <?php
        // Include database connection
        include 'db_connection.php';
        session_start();

        // Check if session variable and cookie exist
        if (!isset($_SESSION['admin_username']) || !isset($_COOKIE['admin_username'])) {
            header("Location: admin_login.php");
            exit();
        }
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
        <div class="back-button">
            <a href=admin_home.php>Back to Manage Students</a>
        </div>
    </div>
    
</body>
</html>


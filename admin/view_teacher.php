<?php
include 'db_connection.php'; // Include database connection
session_start();

// Check if session variable and cookie exist
if (!isset($_SESSION['admin_username']) || !isset($_COOKIE['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}
// Retrieve all teachers from the database
$sql = "SELECT * FROM add_teacher";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Teachers</title>
    <style>
        /* Your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        th:first-child, td:first-child {
            text-align: center;
        }

        th:last-child, td:last-child {
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>View Teachers</h1>
    <table>
        <thead>
        <tr>
            <th>Teacher ID</th>
            <th>Teacher Name</th>
            <th>Subject</th>
            <a href="./manage_teachers.php">Back to Manage Teacher</a>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["teacher_id"] . "</td>";
                echo "<td>" . $row["teacher_name"] . "</td>";
                echo "<td>" . $row["subject"] . "</td>";
               
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No teachers found</td></tr>";
        }
  
        ?>
        </tbody>
    </table>
</div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>

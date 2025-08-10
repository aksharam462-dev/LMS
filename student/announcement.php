<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        /* Your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f2f5; /* Light blue background */
        }

        .container {
            width: 800px;
            background-color: #ffffff; /* White background */
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
        }

        h1 {
            color: #007bff; /* Blue color */
            margin-bottom: 20px;
            text-align: center;
        }

        .announcement {
            border: 1px solid #007bff; /* Blue border */
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: box-shadow 0.3s, transform 0.3s;
        }

        .announcement:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
        }

        .announcement h2 {
            margin-top: 0;
            color: #007bff; /* Blue color */
        }

        .announcement p {
            margin-bottom: 0;
            color: #333; /* Dark text color */
        }
    </style>
</head>
<body>
    <!-- Main content -->
    <div class="container">
        <h1>Announcements</h1>
        <?php
        // Include database connection
        include 'db_connection.php';
       
        session_start();
        
        // Check if the user is not logged in, redirect to login page
        if (!isset($_SESSION['student_name'])) {
            header("Location: student_login.php");
            exit();
        }
      
        // Retrieve announcement data from the database
        $sql = "SELECT * FROM announcements";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Output announcement data
            while ($row = $result->fetch_assoc()) {
                echo "<div class='announcement'>";
                echo "<h2>" . $row["title"] . "</h2>";
                echo "<p>" . $row["description"] . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No announcements available.</p>";
        }

        // Close the database connection
        $conn->close();
        ?>
    </div>
</body>
</html>


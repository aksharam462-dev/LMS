<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Subjects</title>
    <style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f8f9fa; /* Light gray background */
    color: #333; /* Dark text color */
}

nav {
    background-color: #343a40; /* Dark background for the navigation bar */
    color: #fff; /* Light text color */
    padding: 10px 0;
    text-align: center;
}

nav ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
}

nav ul li {
    display: inline;
    margin-right: 20px;
}

nav ul li a {
    color: #fff;
    text-decoration: none;
    transition: color 0.3s; /* Smooth color transition on hover */
}

nav ul li a:hover {
    color: #ffc107; /* Yellow color on hover */
}

.container {
    width: 80%;
    margin: 20px auto;
    background-color: #fff; /* White background for the content */
    padding: 20px;
    border-radius: 5px; /* Rounded corners */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Subtle shadow effect */
}

.subject-link {
    display: inline-block;
    padding: 10px 20px;
    margin: 10px;
    border: 2px solid #007bff; /* Blue border */
    border-radius: 4px;
    color: #007bff; /* Blue text color */
    text-decoration: none;
    transition: background-color 0.3s, color 0.3s;
}

.subject-link:hover {
    background-color: #007bff; /* Blue background on hover */
    color: #fff; /* White text color on hover */
}

h1 {
    margin-bottom: 20px;
    text-align: center;
    color: #333;
}

.container p {
    color: #555;
    line-height: 1.6; /* Improved readability with slightly increased line height */
}

@media (max-width: 768px) {
    /* Responsive styling for smaller screens */
    .container {
        width: 90%;
    }
}
.subject-link {
    display: inline-block;
    padding: 10px 20px;
    margin: 10px;
    border: 2px solid #007bff; /* Blue border */
    border-radius: 4px;
    color: #007bff; /* Blue text color */
    text-decoration: none;
    transition: background-color 0.3s, color 0.3s;
    width: 200px; /* Set a fixed width for the boxes */
    text-align: center; /* Center text horizontally */
    box-sizing: border-box; /* Include padding and border in the element's total width and height */
}

.subject-link:hover {
    background-color: #007bff; /* Blue background on hover */
    color: #fff; /* White text color on hover */
}

    </style>
</head>
<body>
    <!-- Navigation bar -->
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <!-- Add links to other pages if needed -->
        </ul>
    </nav>

    <!-- Main content -->
    <div class="container">
        <h1>Manage Subjects</h1>
        <?php
        // Include database connection
        include 'db_connection.php';
       
        session_start();
        
        // Check if the user is not logged in, redirect to login page
        if (!isset($_SESSION['student_name'])) {
            header("Location: student_login.php");
            exit();
        }
      
        // Retrieve subjects from the database
        $sql = "SELECT * FROM subjects";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<a href='subject_page.php?subject_id=" . $row["subject_id"] . "' class='subject-link'>" . $row["name"] . "</a>";
            }
        } else {
            echo "<p>No subjects available</p>";
        }

        // Close the database connection
        $conn->close();
        ?>
    </div>
</body>
</html>
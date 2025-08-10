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
    border-radius: 10px; /* Rounded corners */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow effect */
    border: 2px solid #007bff; /* Blue border */
}

.subject-box {
    display: inline-block;
    margin: 10px;
    padding: 15px;
    border: 2px solid #007bff; /* Blue border */
    border-radius: 10px; /* Rounded corners */
    color: #333; /* Dark text color */
    text-decoration: none;
    transition: transform 0.3s, border-color 0.3s, color 0.3s;
    text-align: center;
    font-weight: bold; /* Bolder font weight for subject names */
    width: 200px; /* Set a fixed width for the boxes */
}

.subject-box:hover {
    transform: translateY(-5px); /* Move the box up slightly on hover */
    border-color: #0056b3; /* Darker blue border on hover */
    color: #0056b3; /* Darker blue text color on hover */
}

h1 {
    margin-bottom: 20px;
    text-align: center;
    color: #333;
    font-size: 2.5em; /* Larger font size for heading */
    border-bottom: 3px solid #007bff; /* Blue bottom border for heading */
    padding-bottom: 10px; /* Space between heading and content */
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
.logo-container {
            width: 100%;
            text-align: center;
        }

        .logo-img {
            width: 5%;
            height: auto;
            display: inline-block;
        }


    </style>
</head>
<body>
    <!-- Navigation bar -->
    <nav>
        <ul>
            <li><a href="student_home.php">Home</a></li>
            <!-- Add links to other pages if needed -->
        </ul>
    </nav>
    <!-- Main content -->
    <div class="container">
    <div class="logo-container">
            <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
        </div>
        <h1>Manage Skills</h1>
        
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
                echo "<div class='subject-box'>";
                echo "<a href='subject_page.php?subject_id=" . urlencode($row["subject_id"]) . "'>" . $row["name"] . "</a>";
                echo "</div>";
            }
        } else {
            echo "<p>No subjects available</p>";
        }

        // Close the database connection
        $conn->close();
        ?>
    </div>
    <br><br><br>
   
</body>
</html>



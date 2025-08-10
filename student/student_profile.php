<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <style>
        /* Your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f2f5;
        }

        .container {
            width: 500px;
            border: 2px solid #90b2d2;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .header {
            background-color: #3498db;
            color: white;
            text-align: center;
            padding: 1em;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        h1 {
            margin: 0;
            font-size: 24px;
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

        .content {
            padding-top: 20px;
        }

        p {
            margin: 10px 0;
        }

        footer {
            text-align: center;
            padding: 10px;
            background-color: #3498db;
            color: white;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            margin-top: 20px;
        }

        .edit-profile {
            text-align: center;
            margin-top: 20px;
        }

        .edit-profile a {
            color: #3498db;
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #3498db;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }

        .edit-profile a:hover {
            background-color: #3498db;
            color: white;
        }

        input[type="text"][readonly] {
            background-color: #f0f2f5;
            border: none;
        }

        .profile-image {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-image img {
    width: 100px; /* Set the width */
    height: 100px; /* Set the height */
    object-fit: cover; /* Maintain aspect ratio and cover the entire space */
    border-radius: 10px; /* Optional: Add border-radius for rounded corners */
}


    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
            </div>
            <h1>Student Profile</h1>
        </div>
        <div class="content">
            <?php
            session_start(); // Start the session

            // Include database connection
            include 'db_connection.php';
         
            
            // Check if the user is not logged in, redirect to login page
            if (!isset($_SESSION['student_name'])) {
                header("Location: student_login.php");
                exit();
            }
          
            // Retrieve updated student profile data from the database
            $sql = "SELECT * FROM student_profile ORDER BY id DESC LIMIT 1"; // Fetch the latest record
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                // Output data of the first row (assuming there's only one student profile)
                $row = $result->fetch_assoc();
                ?>
                <div class="profile-image">
                    <img src="<?php echo $row["profile_image"]; ?>" alt="Profile Image">
                </div>
                <h2>Profile Information</h2>
                <label for="name"><strong>Name:</strong></label>
                <input type="text" id="name" name="name" value="<?php echo isset($_SESSION['student_name']) ? $_SESSION['student_name'] : ''; ?>" readonly>
                <p><strong>Date of Birth:</strong> <?php echo $row["dob"]; ?></p>
                <p><strong>Sex:</strong> <?php echo $row["sex"]; ?></p>
                <p><strong>Address:</strong> <?php echo $row["address"]; ?></p>
                <p><strong>Subject:</strong> <?php echo $row["subject"]; ?></p>
                <p><strong>Register Number:</strong> <?php echo $row["register_number"]; ?></p>
                <?php
            } else {
                echo "No profile data available.";
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
        <div class="edit-profile">
            <a href="edit_profile.php">Edit Profile</a>
        </div>
        <div class="edit-profile">
            <a href="./student_home.php">Back to Home</a>
        </div>
        <footer>
            <p>&copy; 2024 LMS. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>

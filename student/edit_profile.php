<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <style>
        /* Your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f6f6f6;
            color: #333333;
        }

        .container {
            width: 500px;
            margin: 0 auto;
            padding: 20px;
            border: 2px solid #90b2d2;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="file"] {
            margin-top: 10px;
        }

        input[type="text"],
        input[type="date"],
        input[type="file"],
        select,
        textarea {
            width: calc(100% - 20px);
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Profile</h1>
        </div>
        <div class="content">
            <?php
            // Include database connection
            include 'db_connection.php';
          
            session_start();
            
            // Check if the user is not logged in, redirect to login page
            if (!isset($_SESSION['student_name'])) {
                header("Location: student_login.php");
                exit();
            }
            
            // Retrieve student profile data from the database
            $sql = "SELECT * FROM student_profile";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data of the first row (assuming there's only one student profile)
                $row = $result->fetch_assoc();
                ?>
                <form action="save_profile.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo isset($_SESSION['student_name']) ? $_SESSION['student_name'] : ''; ?>" readonly>
                    <label for="dob">Date of Birth:</label>
                    <input type="date" id="dob" name="dob" value="<?php echo $row['dob']; ?>" required>
                    <label for="sex">Sex:</label>
                    <input type="radio" id="male" name="sex" value="male" <?php if ($row['sex'] == 'male') echo 'checked'; ?> required>
                    <label for="male">Male</label>
                    <input type="radio" id="female" name="sex" value="female" <?php if ($row['sex'] == 'female') echo 'checked'; ?>>
                    <label for="female">Female</label>
                    <label for="address">Address:</label>
                    <textarea id="address" name="address" required><?php echo $row['address']; ?></textarea>
                    <label for="subject">Subject:</label>
                    <input type="text" id="subject" name="subject" value="<?php echo $row['subject']; ?>" required>
                    <label for="register_number">Register Number:</label>
                    <input type="text" id="register_number" name="register_number" value="<?php echo $row['register_number']; ?>" required>
                    <label for="profile_image">Profile Image:</label>
                    <input type="file" id="profile_image" name="profile_image">
                    <input type="submit" value="Update Profile">
                </form>
                <?php
            } else {
                echo "No profile data available.";
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </div>
</body>
</html>

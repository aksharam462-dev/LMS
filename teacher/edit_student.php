<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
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

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        input[type="text"], input[type="radio"] {
            width: calc(100% - 20px);
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="radio"] {
            width: auto;
            margin-bottom: 5px;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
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
            <h1>Edit Student</h1>
        </div>
        <div class="content">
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
            
            // Check if register number is provided
            if(isset($_GET['register_number'])) {
                $register_number = $_GET['register_number'];

                // Retrieve student data from the database based on the register number
                $sql = "SELECT * FROM addstudents WHERE register_number = '$register_number'";
                $result = $conn->query($sql);

                if($result->num_rows > 0) {
                    // Display the form with student details pre-filled for editing
                    $row = $result->fetch_assoc();
                    ?>
                    <form action="update_student.php" method="POST">
                        <input type="hidden" name="register_number" value="<?php echo $row['register_number']; ?>">
                        <label for="student_name">Student Name:</label>
                        <input type="text" id="student_name" name="student_name" value="<?php echo $row['student_name']; ?>" required>
                        
                        <label for="subject">Subject:</label>
                        <input type="text" id="subject" name="subject" value="<?php echo $row['subject']; ?>" required>

                        <label for="year_of_admission">Year of Admission:</label>
                        <input type="text" id="year_of_admission" name="year_of_admission" value="<?php echo $row['year_of_admission']; ?>" required>

                        <label for="batch_number">Batch Number:</label>
                        <input type="text" id="batch_number" name="batch_number" value="<?php echo $row['batch_number']; ?>" required>

                        <label>Gender:</label>
                        <div>
                            <input type="radio" id="male" name="gender" value="male" <?php if($row['gender'] === 'male') echo 'checked'; ?> required>
                            <label for="male">Male</label>
                        </div>
                        <div>
                            <input type="radio" id="female" name="gender" value="female" <?php if($row['gender'] === 'female') echo 'checked'; ?> required>
                            <label for="female">Female</label>
                        </div>

                        <input type="submit" value="Update Student">
                    </form>
                    <?php
                } else {
                    echo "No student found with the provided register number.";
                }
            } else {
                echo "Register number not provided.";
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
        <footer>
            <p>&copy; 2024 LMS. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>


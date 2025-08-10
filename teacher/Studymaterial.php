<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Study Material</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f1f1f1;
        }

        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 800px;
            height: 400px;
            width: 100%;
            text-align: center;
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="file"] {
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            padding: 8px;
            width: 100%;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 3px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        p {
            margin-top: 20px;
            color: #555;
        }
        .header {background-color: #3498db
            ;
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

        /* Navigation bar styles */
        .navbar {
            background-color:#3498db ;
            overflow: hidden;
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
        }

        .navbar a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }

        .logout {
            float: right;
        }
    </style>
</head>
<body>
    
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
            </div>
            <h1>Upload Study Material</h1>
        </div>
        <div class="navbar">
            <a href="teahome.php"><i class="fas fa-home"></i>Home</a>
            <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
        </div>
        
        <form id="studyMaterialForm" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" id="subject_id" name="subject_id" value="<?php echo isset($_GET['subject_id']) ? $_GET['subject_id'] : '3'; ?>">
            <label for="file">Select File:</label>
            <input type="file" id="file" name="file" required><br><br>
            
            <input type="submit" value="Upload Study Material">
        </form>

        <?php
        include 'db_connection.php';
       
        session_start();
        
        if (!isset($_SESSION['teacher_name'])) {
            header("Location: userlogin.php");
            exit();
        }
        
        $teacher_name = $_SESSION['teacher_name'];
        // Include the database connection
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $subjectId = $_POST['subject_id'];
            $fileName = $_FILES['file']['name'];
            $fileTmpName = $_FILES['file']['tmp_name'];
            $fileSize = $_FILES['file']['size'];
            $fileError = $_FILES['file']['error'];
            $fileType = $_FILES['file']['type'];

            // Check if file was uploaded without errors
            if ($fileError === 0) {
                // Move uploaded file to desired directory
                $uploadDir = 'uploads/';
                $filePath = $uploadDir . $fileName;
                if (move_uploaded_file($fileTmpName, $filePath)) {
                    // Insert file information into database
                    $sql = "INSERT INTO study_materials (file_name, file_path, subject_id) VALUES ('$fileName', '$filePath', '$subjectId')";
                    if ($conn->query($sql) === TRUE) {
                        echo "<p>Study material uploaded successfully.</p>";
                    } else {
                        echo "<p>Error: " . $sql . "<br>" . $conn->error . "</p>";
                    }
                } else {
                    echo "<p>Error moving uploaded file.</p>";
                }
            } else {
                echo "<p>Error uploading file.</p>";
            }
        }

        $conn->close();
        ?>
    </div>
</body>
</html>



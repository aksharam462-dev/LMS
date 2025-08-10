<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Materials</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
        }

        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        li {
            margin-bottom: 15px;
            padding: 15px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: 2px solid #007bff;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        li:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .logo-container {
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-img {
            width: 80px;
            height: auto;
        }

        .navigation {
            text-align: center;
            margin-top: 20px;
        }

        .navigation a {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
            margin-right: 10px;
        }

        .navigation a:last-child {
            margin-right: 0;
        }

        .navigation a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo-container">
        <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
        </div>
        <h1>Study Materials</h1>
        <?php
        include 'db_connection.php';

        session_start();

        // Check if the user is not logged in, redirect to login page
        if (!isset($_SESSION['student_name'])) {
            header("Location: student_login.php");
            exit();
        }

        // Check if subject_id is provided in the URL
        if(isset($_GET['subject_id'])) {
            $subjectId = $_GET['subject_id'];

            // Fetch study materials for the subject
            $sql = "SELECT * FROM study_materials WHERE subject_id = '$subjectId'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                // Display the study materials
                echo "<ul>";
                while($row = $result->fetch_assoc()) {
                    echo "<li><a href='{$row['file_path']}' target='_blank'>{$row['file_name']}</a></li>";
                }
                echo "</ul>";
            } else {
                echo "No study materials found for Subject.";
            }
        } else {
            echo "Subject ID not provided.";
        }

        $conn->close();
        ?>
        <div class="navigation">
            <a href="student_home.php">Home</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>

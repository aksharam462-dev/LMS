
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

// Check if announcement ID is set and retrieve announcement data based on ID
if (isset($_POST['announcement_id'])) {
    $announcement_id = $_POST['announcement_id'];
    $sql = "SELECT * FROM announcements WHERE id='$announcement_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $title = $row['title'];
        $description = $row['description'];
    } else {
        // Handle case where announcement with specified ID is not found
        echo "Announcement not found!";
        exit(); // Stop further execution
    }
} else {
    // Handle case where announcement ID is not provided
    echo "Announcement ID not provided!";
    exit(); // Stop further execution
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Announcement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
        }

        .container {
            width: 800px;
            margin: 50px auto;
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

        h2 {
            margin-top: 0;
            font-size: 24px;
            text-align: center;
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

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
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
            <div class="logo-container">
                <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
            </div>
            <h2>Edit Announcement</h2>
        </div>
        <form action="edit_announcement_process.php" method="POST">
            <input type="hidden" name="announcement_id" value="<?php echo $announcement_id; ?>">
            <label for="title">Title:</label><br>
            <input type="text" id="title" name="title" value="<?php echo isset($title) ? $title : ''; ?>" required><br><br>
            
            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" required><?php echo isset($description) ? $description : ''; ?></textarea><br><br>

            <input type="submit" value="Update Announcement">
        </form>
        <div style="text-align: center; margin-top: 20px;">
            <button onclick="location.href='teahome.html'">Back</button>
        </div>
    </div>
   
</body>
</html>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements</title>
    <style>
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
            width: 800px;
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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        .delete-btn, .edit-btn {
            background-color: #e74c3c;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
        }

        .delete-btn:hover, .edit-btn:hover {
            background-color: #c0392b;
        }

        .add-btn {
            background-color: #3498db;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 10px;
        }

        .add-btn:hover {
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
            <h1>Announcements</h1>
        </div>
        <div class="content">
            <button class="add-btn" onclick="location.href='add_announcement.php'">Add Announcement</button>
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
            
           
            // Retrieve announcement data from the database
            $sql = "SELECT * FROM announcements";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output announcement data in a table
                echo "<table>";
                echo "<tr><th>Title</th><th>Description</th><th>Action</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["title"] . "</td>";
                    echo "<td>" . $row["description"] . "</td>";
                    echo "<td>
                            <form action='edit_announcement.php' method='POST'>
                                <input type='hidden' name='announcement_id' value='" . $row["id"] . "'>
                                <button type='submit' class='edit-btn'>Edit</button>
                            </form>
                            <form action='delete_announcement.php' method='POST'>
                                <input type='hidden' name='announcement_id' value='" . $row["id"] . "'>
                                <button type='submit' class='delete-btn'>Delete</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "No announcement available.";
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <button onclick="location.href='teahome.php'">Back</button>
        </div>
        <footer>
            <p>&copy; 2024 LMS. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>
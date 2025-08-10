<!-- admin_announcement.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Admin Announcement</title>
    <style>
       body {
    font-family: Arial, sans-serif;
    background-color: #f6f6f6;
    margin: 0;
    padding: 0;
}

.container {
    width: 80%;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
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

textarea,
select,
input[type="submit"] {
    width: 100%;
    padding: 8px;
    margin-bottom: 10px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

input[type="submit"] {
    background-color: #3498db;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #2980b9;
}

.announcement-item {
    margin-bottom: 10px;
    border-bottom: 1px solid #ccc;
    padding-bottom: 5px;
}

.announcement-item:last-child {
    border-bottom: none;
}

.announcement-text {
    font-weight: bold;
}

.announcement-options {
    margin-top: 5px;
}

.announcement-options button {
    background-color: #e74c3c;
    color: white;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    margin-right: 5px;
    padding: 5px 10px;
}

.announcement-options button:hover {
    background-color: #c0392b;
}


    </style>
</head>
<body>
    <div class="container">
        <h2>Provide Announcement</h2>
        <form action="process_announcement.php" method="post">
            <label for="announcement">Announcement:</label>
            <textarea id="announcement" name="announcement" rows="4" cols="50" required></textarea>
            <label for="announcement_type">For:</label>
            <select id="announcement_type" name="announcement_type" required>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>
            <input type="submit" value="Submit">
        </form>
        
        <h2>Existing Announcements</h2>
        <?php
        // Include the database connection
        include 'db_connection.php';
        session_start();

        // Check if session variable and cookie exist
        if (!isset($_SESSION['admin_username']) || !isset($_COOKIE['admin_username'])) {
            header("Location: admin_login.php");
            exit();
        }
        // Check if the edit form is submitted
        if (isset($_POST['edit_announcement'])) {
            $announcement_id = $_POST['announcement_id'];
            $new_announcement = $_POST['new_announcement'];

            $sql = "UPDATE admin_announcements SET announcement='$new_announcement' WHERE announce_id=$announcement_id";
            $conn->query($sql);
        }

        // Check if the delete button is clicked
        if (isset($_POST['delete_announcement'])) {
            $announcement_id = $_POST['announcement_id'];

            $sql = "DELETE FROM admin_announcements WHERE announce_id=$announcement_id";
            $conn->query($sql);
        }

        // Retrieve existing announcements from the database
        $sql = "SELECT * FROM admin_announcements";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<div class="announcement-item">';
                echo '<p class="announcement-text">' . $row["announcement"] . '</p>';
                echo '<div class="announcement-options">';
                echo '<form method="post">';
                echo '<input type="hidden" name="announcement_id" value="' . $row["announce_id"] . '">';
                echo '<input type="text" name="new_announcement" value="' . $row["announcement"] . '">';
                echo '<button type="submit" name="edit_announcement">Edit</button>';
                echo '</form>';
                echo '<form method="post">';
                echo '<input type="hidden" name="announcement_id" value="' . $row["announce_id"] . '">';
                echo '<button type="submit" name="delete_announcement">Delete</button>';
                echo '</form>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "<p>No announcements</p>";
        }

        // Close the database connection
        $conn->close();
        ?>
    </div>
</body>
</html>



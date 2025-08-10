<?php
include 'db_connection.php'; // Include database connection
session_start();

// Check if session variable and cookie exist
if (!isset($_SESSION['admin_username']) || !isset($_COOKIE['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}
// Delete teacher if delete button is clicked
if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $sql = "DELETE FROM add_teacher WHERE id=$delete_id";
    if ($conn->query($sql) === TRUE) {
        echo "Teacher deleted successfully.";
    } else {
        echo "Error deleting teacher: " . $conn->error;
    }
}

// Retrieve teachers from the database
$sql = "SELECT * FROM add_teacher";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Delete Teacher</title>
        <style>
            table {
                width: 100%;
                border-collapse: collapse;
            }

            table, th, td {
                border: 1px solid black;
                padding: 8px;
                text-align: center;
            }

            th {
                background-color: #f2f2f2;
            }

            .edit-button, .delete-button {
                padding: 5px 10px;
                text-decoration: none;
                color: white;
                border-radius: 5px;
            }

            .edit-button {
                background-color: #4CAF50;
            }

            .delete-button {
                background-color: #f44336;
            }
        </style>
    </head>
    <body>
        <h1>Delete Teacher</h1>
        <table>
            <tr>
                <th>Teacher ID</th>
                <th>Teacher Name</th>
                <th>Subject</th>
                <th>Action</th>
                <a href="./manage_teachers.php">Back to Manage Teacher</a>
            </tr>
            <?php
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $row["teacher_id"]; ?></td>
                    <td><?php echo $row["teacher_name"]; ?></td>
                    <td><?php echo $row["subject"]; ?></td>
                    <td>
                        <a class="edit-button" href="edit_teacher.php?id=<?php echo $row["id"]; ?>">Edit</a>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $row["id"]; ?>">
                            <button class="delete-button" type="submit" onclick="return confirm('Are you sure you want to delete this teacher?')">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
    </html>
    <?php
} else {
    echo "No teachers available.";
}

// Close the database connection
$conn->close();
?>

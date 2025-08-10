<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- FontAwesome CSS -->
    <style>
        /* Reset default margin and padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        /* Page container */
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Heading styles */
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 11px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        /* Form styles */
        form {
            margin-top: 20px;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 10px;
        }

        input[type="text"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 60%;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        /* Box styles for subjects */
        .subject-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Trash icon styles */
        .trash-icon {
            color: #e74c3c; /* Red color for the trash icon */
            cursor: pointer;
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

        /* Home and Logout symbol styles */
        .fas {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
            </div>
            <h1>Skills</h1>
        </div>
        <div class="navbar">
            <a href="teahome.php"><i class="fas fa-home"></i>Home</a>
            <a class="logout" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
        </div>
        <table>
            <tr>
                <th>Subject Name</th>
                <th>Action</th>
            </tr>
            
            <?php
            // Include database connection
            include 'db_connection.php';

            // Retrieve subjects from the database
            $sql = "SELECT * FROM subjects";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>";
                    echo "<div class='subject-box'><a href='subject_page.php?subject_id=" . $row["subject_id"] . "'>" . $row["name"] . "</a></div>";
                    echo "</td>";
                    echo "<td>";
                    echo "<i class='fas fa-trash-alt trash-icon' onclick='deleteSubject(" . $row["subject_id"] . ")'></i>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No subjects available</td></tr>";
            }

            // Close the database connection
            $conn->close();
            ?>
        </table>
        <form action="add_subject.php" method="POST">
            <label for="name">Subject Name:</label>
            <input type="text" id="name" name="name" required>
            <input type="submit" value="Add Subject">
        </form>
    </div>

    <!-- JavaScript for deleting subjects -->
    <script>
        function deleteSubject(subjectId) {
            if (confirm("Are you sure you want to delete this subject?")) {
                // Create an AJAX request
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "delete_subject.php", true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        // Reload the page after successful deletion
                        window.location.reload();
                    }
                };
                xhr.send("subject_id=" + subjectId);
            }
        }
    </script>

</body>
</html>

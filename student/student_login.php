<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f6f6f6;
            color: #333333;
        }

        header, nav, footer {
            background-color: #3498db;
            color: white;
            text-align: center;
            padding: 1em;
            border-bottom: 2px solid #2980b9;
        }

        nav {
            margin-bottom: 10px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 20px;
            border: 1px solid #000000;
            padding: 5px 10px;
            border-radius: 5px;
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

        section {
            padding: 20px;
            text-align: center;
            border: 2px solid #90b2d2;
            background-color: #ffffff;
            max-width: 400px;
            margin: 0 auto;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            margin: 10px 0;
        }

        input {
            padding: 8px;
            margin-bottom: 15px;
            width: 100%;
        }

        button {
            background-color: #3498db;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            height: 3%;
            background-color: #3498db;
            border-top: 3px solid #2980b9;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo-container">
            <img class="logo-img" src="../images/JIPMER_Logo.png" alt="logo">
        </div>
        <h1>Student Login</h1>
    </header>

    <nav>
        <a href="../index.html">Home</a>
        <a href="../contact.html">Contact</a>
        <a href="../about.html">About</a>
        <a href="./student_login.html">Student Login</a>
    </nav>

    <section id="login">
        <div class="login-box">
            <h2>Student Login</h2>
            <?php
            // Database connection parameters
            $host = 'localhost'; // or your database host
            $username = 'root'; // your database username
            $password = ''; // your database password
            $database = 'jipmer_lms'; // your database name

            // Connect to the database
            $conn = new mysqli($host, $username, $password, $database);
            // Start a session
            session_start();

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // If form is submitted
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Retrieve form data
                $username = $_POST['username'];
                $password = $_POST['password'];

                // SQL query to retrieve user data from the database
                $sql = "SELECT * FROM addstudents WHERE student_name='$username'";
                $result = $conn->query($sql);

                // If user exists
                if ($result->num_rows > 0) {
                    // Fetch user data
                    $row = $result->fetch_assoc();
                    // Verify password
                    if ($password == $row['register_number']) {
                        // Store student name in session
                        $_SESSION['student_name'] = $row['student_name'];

                        // Redirect user to the student_home.php page after successful login
                        header("Location: student_home.php");
                        exit();
                    } else {
                        // Display error message
                        echo "<p>Invalid username or password</p>";
                    }
                } else {
                    // Display error message
                    echo "<p>Invalid username or password</p>";
                }
            }

            // Close database connection
            $conn->close();
            ?>
            <form action="student_login.php" method="post">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Login</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 LMS. All rights reserved.</p>
    </footer>
</body>
</html>



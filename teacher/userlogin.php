<?php
session_start(); // Start session

// Database connection parameters
$host = 'localhost'; // or your database host
$username = 'root'; // your database username
$password = ''; // your database password
$database = 'jipmer_lms'; // your database name

// Connect to the database
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $teacher_id = $_POST['teacherId']; // Changed from 'teacher_id' to 'teacherId'
    $teacher_name = $_POST['teacherName']; // Changed from 'teacher_name' to 'teacherName'

    // SQL query to retrieve teacher data from the database
    $sql = "SELECT * FROM add_teacher WHERE teacher_id='$teacher_id' AND teacher_name='$teacher_name'";
    $result = $conn->query($sql);

    // If teacher exists
    if ($result->num_rows > 0) {
        // Store the teacher's name in a session variable
        $row = $result->fetch_assoc();
        $_SESSION['teacher_name'] = $row['teacher_name'];

        // Redirect user to the teahome.html page after successful login
        header("Location: teahome.php");
        exit();
    } else {
        // Display error message
        $login_error = "Invalid teacher ID or name";
    }
}

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Login</title>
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
        <h1>Teacher Login</h1>
    </header>

    <nav>
        <a href="../index.html">Home</a>
        <a href="../contact.html">Contact</a>
        <a href="../about.html">About</a>
        <a href="./userlogin.html">User Login</a>
    </nav>

    <section id="login">
        <div class="login-box">
            <h2>Teacher Login</h2>
            <?php if(isset($loginError)): ?>
                <p style="color: red;"><?php echo $loginError; ?></p>
            <?php endif; ?>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="teacherName">Teacher Name</label>
                <input type="text" id="teacherName" name="teacherName" required>
                <label for="teacherId">Teacher ID</label>
                <input type="password" id="teacherId" name="teacherId" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 LMS. All rights reserved.</p>
    </footer>
</body>
</html>


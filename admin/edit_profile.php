<?php
include 'db_connection.php'; // Include database connection
session_start();

// Check if session variable and cookie exist
if (!isset($_SESSION['admin_username']) || !isset($_COOKIE['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $dob = $_POST['dob'];
    $sex = $_POST['sex'];
    $address = $_POST['address'];

    // Update admin profile data in the database
    $sql = "UPDATE admin_profile SET name='$name', email='$email', phone_number='$phone_number', dob='$dob', sex='$sex', address='$address' WHERE id=1"; // Assuming there's only one admin profile
    if ($conn->query($sql) === TRUE) {
        // Redirect to admin profile page
        header("Location: admin_profile.php");
        exit();
    } else {
        echo "Error updating profile: " . $conn->error;
    }
}

// Retrieve current admin profile data from the database
$sql = "SELECT * FROM admin_profile WHERE id=1"; // Assuming there's only one admin profile
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Profile</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f0f2f5;
                margin: 0;
                padding: 0;
            }

            .container {
                max-width: 600px;
                margin: 20px auto;
                padding: 20px;
                background-color: #fff;
                border-radius: 5px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            h1 {
                text-align: center;
            }

            label {
                display: block;
                margin-bottom: 5px;
                font-weight: bold;
            }

            input[type="text"],
            input[type="email"],
            input[type="date"],
            select,
            textarea {
                width: 100%;
                padding: 8px;
                margin-bottom: 10px;
                border: 1px solid #ccc;
                border-radius: 4px;
                box-sizing: border-box;
            }

            input[type="submit"] {
                width: 100%;
                background-color: #3498db;
                color: #fff;
                padding: 10px;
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
            <h1>Edit Profile</h1>
            <form method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo $row["name"]; ?>" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo $row["email"]; ?>" required>

                <label for="phone_number">Phone Number:</label>
                <input type="text" id="phone_number" name="phone_number" value="<?php echo $row["phone_number"]; ?>">

                <label for="dob">Date of Birth:</label>
                <input type="date" id="dob" name="dob" value="<?php echo $row["dob"]; ?>" required>

                <label for="sex">Sex:</label>
                <select id="sex" name="sex" required>
                    <option value="Male" <?php if ($row["sex"] == "Male") echo "selected"; ?>>Male</option>
                    <option value="Female" <?php if ($row["sex"] == "Female") echo "selected"; ?>>Female</option>
                    <option value="Other" <?php if ($row["sex"] == "Other") echo "selected"; ?>>Other</option>
                </select>

                <label for="address">Address:</label>
                <textarea id="address" name="address" required><?php echo $row["address"]; ?></textarea>

                <input type="submit" value="Save">
            </form>
        </div>
    </body>
    </html>
    <?php
} else {
    echo "No profile data available.";
}

// Close the database connection
$conn->close();
?>



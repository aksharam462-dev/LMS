<?php
include 'db_connection.php'; // Include database connection

session_start();

// Check if session variable and cookie exist
if (!isset($_SESSION['admin_username']) || !isset($_COOKIE['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}


// Function to validate email address
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to format and validate phone number
function formatAndValidatePhoneNumber($phoneNumber) {
    // Remove all non-numeric characters
    $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);

    // Check if the phone number is exactly 10 digits
    if (strlen($phoneNumber) === 10) {
        // Format the phone number (###) ###-####
        return '('.substr($phoneNumber, 0, 3).') '.substr($phoneNumber, 3, 3).'-'.substr($phoneNumber, 6);
    } else {
        // Return false if the phone number is not valid
        return false;
    }
}

// Retrieve updated admin profile data from the database
$sql = "SELECT * FROM admin_profile ORDER BY id DESC LIMIT 1"; // Assuming your admin table is named 'admin'
$result = $conn->query($sql);

if (!$result) {
    die("Error executing query: " . $conn->error);
}

if ($result->num_rows > 0) {
    // Output data of the first row (assuming there's only one admin profile)
    $row = $result->fetch_assoc();

    // Validate email
    $email = validateEmail($row["email"]) ? $row["email"] : "Invalid Email";

    // Format and validate phone number
    $phoneNumber = formatAndValidatePhoneNumber($row["phone_number"]);
    $phoneNumber = $phoneNumber ? $phoneNumber : "Invalid Phone Number";

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Profile</title>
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
                width: 500px;
                border: 2px solid #90b2d2;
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

            .edit-profile {
                text-align: center;
                margin-top: 20px;
            }

            .edit-profile a {
                color: #3498db;
                text-decoration: none;
                padding: 5px 10px;
                border: 1px solid #3498db;
                border-radius: 5px;
                transition: background-color 0.3s, color 0.3s;
            }

            .edit-profile a:hover {
                background-color: #3498db;
                color: white;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>Admin Profile</h1>
            </div>
            <div class="content">
                <h2>Profile Information</h2>
                <p><strong>Name:</strong> <?php echo $row["name"]; ?></p>
                <p><strong>Email:</strong> <?php echo $email; ?></p>
                <p><strong>Phone Number:</strong> <?php echo $phoneNumber; ?></p>
                <p><strong>Date of Birth:</strong> <?php echo $row["dob"]; ?></p>
                <p><strong>Sex:</strong> <?php echo $row["sex"]; ?></p>
                <p><strong>Address:</strong> <?php echo $row["address"]; ?></p>
                <!-- You can add more fields here as needed -->
            </div>
            <div class="edit-profile">
                <a href="edit_profile.php">Edit Profile</a>
            </div>
            <div class="edit-profile">
                <a href="./admin_home.php">Back to Home</a>
            </div>
            <footer>
                <p>&copy; 2024 LMS. All rights reserved.</p>
            </footer>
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



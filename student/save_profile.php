<?php
session_start();

// Include database connection
include 'db_connection.php';

// Get the student ID
$id = $_POST['id'];

// Other form data
$name = $_POST['name'];
$dob = $_POST['dob'];
$sex = $_POST['sex'];
$address = $_POST['address'];
$subject = $_POST['subject'];
$register_number = $_POST['register_number'];

// Handle file upload
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["profile_image"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Check if image file is a actual image or fake image
if (isset($_POST["submit"])) {
    $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
    if ($check !== false) {
        echo "File is an image - " . $check["mime"] . ".";
        $uploadOk = 1;
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
    }
}

// Check file size
if ($_FILES["profile_image"]["size"] > 500000) {
    echo "Sorry, your file is too large.";
    $uploadOk = 0;
}

// Allow certain file formats
if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif") {
    echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
    $uploadOk = 0;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    echo "Sorry, your file was not uploaded.";
// if everything is ok, try to upload file
} else {
    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        echo "The file " . htmlspecialchars(basename($_FILES["profile_image"]["name"])) . " has been uploaded.";
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}

// Update the database with the new image path
$sql = "UPDATE student_profile SET name='$name', dob='$dob', sex='$sex', address='$address', subject='$subject', register_number='$register_number', profile_image='$target_file' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully";
    // Redirect to profile.php
    header("Location: student_profile.php");
    exit();
} else {
    echo "Error updating record: " . $conn->error;
}

// Close the database connection
$conn->close();
?>


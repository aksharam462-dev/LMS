<?php
include_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $announcement = $_POST['announcement'];
    $announcement_type = $_POST['announcement_type'];

    $sql = "INSERT INTO admin_announcements (announcement, type) VALUES ('$announcement', '$announcement_type')";
    if ($conn->query($sql) === TRUE) {
        echo "Announcement added successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>


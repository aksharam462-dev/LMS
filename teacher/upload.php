<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES["file"])) {
        $file = $_FILES["file"];

        // File details
        $fileName = $file["name"];
        $fileTmpName = $file["tmp_name"];
        $fileError = $file["error"];

        // Check for errors
        if ($fileError === 0) {
            // File is valid, move to destination directory
            $uploadPath = "./uploads/" . $fileName;
            move_uploaded_file($fileTmpName, $uploadPath);
            
            // Redirect to visualization page with the file name as a query parameter
            header("Location: visualization.php?file=" . urlencode($fileName));
            exit();
        } else {
            // Handle file upload error
            echo "Error uploading file. Please try again.";
        }
    } else {
        // No file uploaded
        echo "Please select a file to upload.";
    }
}
?>

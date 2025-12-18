<?php
session_start();
include 'databases/config.php';
date_default_timezone_set('Asia/Kolkata');
    include 'databases/config.php';
    if ($_SESSION['SID'] == session_id()) {
        $user_id = $_SESSION["user_id"];
        $name = $_SESSION["user_name"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit']) && isset($_FILES["file"]) && $_FILES["file"]["error"] == 0) {
        $currentDate = date("Y-m-d");

        $checkExistingQuery = "SELECT * FROM status WHERE DATE(date) = ?";
        $stmt = $conn->prepare($checkExistingQuery);
        $stmt->bind_param("s", $currentDate);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $postId = $row["id"];

            $uploadDirectory = "uploads/";
            $fileExtension = pathinfo(basename($_FILES["file"]["name"]), PATHINFO_EXTENSION);

            $uploadedFile = time() . '.' . $fileExtension;

            $targetFilePath = $uploadDirectory . $uploadedFile;

            if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
                $updateQuery = "UPDATE status SET post = ? WHERE id = ?";
                $stmt = $conn->prepare($updateQuery);
                $stmt->bind_param("si", $targetFilePath, $postId);
                $stmt->execute();

                echo "<script>alert('File uploaded and post updated successfully!!'); window.location='admin_dashboard.php';</script>";
            } else {
                echo "<script>alert('Error moving uploaded file.'); window.location='admin_dashboard.php';</script>";
            }
        } else {
            $deletePreviousQuery = "SELECT post FROM status WHERE date < '$current_date'";
                $result = $conn->query($deletePreviousQuery);
    
                while ($row = $result->fetch_assoc()) {
                    $postFile = $row["post"];
                    if ($postFile !== null) {
                        unlink($postFile);
                    }
                }
            $deletePreviousQuery = "DELETE FROM status WHERE date < '$current_date'";
            if ($conn->query($deletePreviousQuery) === TRUE) {
                
            $fileExtension = pathinfo(basename($_FILES["file"]["name"]), PATHINFO_EXTENSION);
            $uploadedFile = time() . '.' . $fileExtension;

            $targetFilePath = $uploadDirectory . $uploadedFile;

            if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
                $insertQuery = "INSERT INTO status (post, date) VALUES (?, ?)";
                $stmt = $conn->prepare($insertQuery);
                $stmt->bind_param("ss", $targetFilePath, $currentDate);
                $stmt->execute();

                echo "<script>alert('File uploaded and new status added successfully.'); window.location='admin_dashboard.php';</script>";
            } else {
                echo "<script>alert('Error moving uploaded file.'); window.location='admin_dashboard.php';</script>";
            }
          }
        }
    } else {
        echo "<script>alert('File upload error: " . $_FILES["file"]["error"] . "'); window.location='admin_dashboard.php';</script>";
    }
} else {
    echo "<script>alert('Error uploading file.'); window.location='admin_dashboard.php';</script>";
}
} else {
    header('admin_dashboard.php');
} 
$conn->close();
?>

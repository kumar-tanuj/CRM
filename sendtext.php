<?php
date_default_timezone_set('Asia/Kolkata');
$current_date = date("Y-m-d");
session_start();

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["text"]) && !empty($_POST["text"])) {
            include 'databases/config.php';

            $text = $conn->real_escape_string($_POST["text"]);

            $checkExistingQuery = "SELECT * FROM status WHERE date = '$current_date'";
            $result = $conn->query($checkExistingQuery);

            if ($result->num_rows > 0) {
                $updateQuery = "UPDATE status SET content = '$text', status_by = '$name' WHERE date = '$current_date'";
                if ($conn->query($updateQuery) === TRUE) {
                    echo "<script>alert('Text updated successfully!!'); window.location='admin_dashboard.php';</script>";
                } else {
                    echo "<script>alert('Error updating record: " . $conn->error . "'); window.location='admin_dashboard.php';</script>";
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
        
                $insertQuery = "INSERT INTO status (content, status_by, date) VALUES ('$text', '$name', '$current_date')";
                if ($conn->query($insertQuery) === TRUE) {
                    echo "<script>alert('Text inserted successfully!!'); window.location='admin_dashboard.php';</script>";
                } else {
                    echo "<script>alert('Error inserting record: " . $conn->error . "'); window.location='admin_dashboard.php';</script>";
                }
            }

            $conn->close();
        } else {
            echo "<script>alert('Text field is empty'); window.location='admin_dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Form not submitted'); window.location='admin_dashboard.php';</script>";
    }
} else {
    header('admin_dashboard.php');
    exit();
}
?>

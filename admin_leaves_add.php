<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $leaveType = $conn->real_escape_string($_POST["field1"]);
        $startDate = $conn->real_escape_string($_POST["field2"]);
        $endDate = $conn->real_escape_string($_POST["field3"]);
        $description = $conn->real_escape_string($_POST["field4"]);

        $sql = "INSERT INTO leave_applications (user_name, leave_type, start_date, end_date, description) VALUES ('$name', '$leaveType', '$startDate', '$endDate', '$description')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Leave Applied!'); window.location='admin_leaves_page.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
} else {
    header('location: index.php');
    exit();
}

$conn->close();
?>

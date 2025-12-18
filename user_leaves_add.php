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

        $stmt = $conn->prepare("INSERT INTO leave_applications (user_name, leave_type, start_date, end_date, description) VALUES (?, ?, ?, ?, ?)");

        $stmt->bind_param("sssss", $name, $leaveType, $startDate, $endDate, $description);

        if ($stmt->execute()) {
            echo "<script>alert('Leave Applied!'); window.location='user_leaves_page.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
} else {
    header('location: index.php');
}

$conn->close();
?>

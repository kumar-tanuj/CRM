<?php
session_start();
include 'databases/config.php';
if ($_SESSION['SID'] == session_id()) {
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $leaveId = $_POST['leaveId'];

    $stmt = $conn->prepare("UPDATE leave_applications SET status = 'Not Approved' WHERE id = ?");
    $stmt->bind_param("i", $leaveId);

    if ($stmt->execute()) {
        echo "<script>alert('Leave Disapproved!'); window.location='admin_leaves_page.php';</script>";
    } else {
        echo "Error updating leave application: " . $stmt->error;
    }

    $stmt->close();
}
} else {
    header('location: index.php');
}

$conn->close();
?>
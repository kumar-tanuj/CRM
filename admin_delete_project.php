<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
if (isset($_POST['userId'])) {
    $userId = $_POST['userId'];

    $deleteUserStmt = $conn->prepare("DELETE FROM memberes WHERE members_id = ?");
    $deleteUserStmt->bind_param("i", $userId);

    if ($deleteUserStmt->execute()) {
        echo json_encode(array("status" => "success"));
    } else {
        echo json_encode(array("status" => "error", "message" => "Failed to delete member from Team"));
    }
    $deleteTasksStmt->close();
} else {
    echo json_encode(array("status" => "error", "message" => "User ID not provided"));
}
} else {
    header('location: index.php');
    exit();
}
$conn->close();
?>

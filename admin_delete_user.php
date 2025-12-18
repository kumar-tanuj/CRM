<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['userId'])) {
        $userId = $_POST['userId'];

        $stmt = $conn->prepare("DELETE FROM members WHERE members_id = ?");
        $stmt->bind_param("i", $userId);

        if ($stmt->execute()) {
            echo "User deleted successfully";
        } else {
            echo "Error deleting user: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Invalid request";
    }
} else {
    header('location: index.php');
    exit();
}
$conn->close();
?>

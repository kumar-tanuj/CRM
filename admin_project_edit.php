<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    if (isset($_POST['submit'])) {
        // Retrieve form data
        $projectId = $conn->real_escape_string($_POST['projectId']);
        $projectName = $conn->real_escape_string($_POST['project_name']);
        $clientName = $conn->real_escape_string($_POST['client_name']);
        $assignedTo = $conn->real_escape_string($_POST['member']);

        if (isset($_POST["hours"]) && isset($_POST["minutes"])) {
            $hours = $conn->real_escape_string($_POST["hours"]);
            $minutes = $conn->real_escape_string($_POST["minutes"]);
            $time = sprintf("%02d Hr : %02d Mnts", $hours, $minutes);

        } elseif (isset($_POST["hours"])) {
            $time = $conn->real_escape_string($_POST["hours"]) . " hours";
        } elseif (isset($_POST["minutes"])) {
            $time = $conn->real_escape_string($_POST["minutes"]) . " minutes";
        } else {
            $time = "Not specified";
        }

        $priority = $conn->real_escape_string($_POST['priority']);

        $sql = "UPDATE projects SET project_name = '$projectName', client_name = '$clientName', assigned_to = '$assignedTo', est_time = '$time', priority = '$priority' WHERE project_id = '$projectId'";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Project details updated Successfully!'); window.location='admin_project_page.php';</script>";
        } else {
            echo "Error updating project details: " . $conn->error;
        }
    }
} else {
    echo "<script>alert('Session not valid'); window.location='index.php';</script>";
    exit();
}

$conn->close();
?>

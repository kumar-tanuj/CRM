<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $project_name = $_POST["project_name"];
        $taskName = $_POST["task_name"];

        if (isset($_POST["hours"]) && isset($_POST["minutes"])) {
            $hours = $_POST["hours"];
            $minutes = $_POST["minutes"];
            $time = sprintf("%02d Hr : %02d Mnts", $hours, $minutes);
        } elseif (isset($_POST["hours"])) {
            $time = $_POST["hours"] . " hours";
        } elseif (isset($_POST["minutes"])) {
            $time = $_POST["minutes"] . " minutes";
        } else {
            $time = "Not specified";
        }

        $udrstdReq = $_POST["undrstd_req"];

        date_default_timezone_set('Asia/Kolkata');
        $current_date = date("Y-m-d");

        // Prepare and execute query to get project details
        $stmt = $conn->prepare("SELECT * FROM projects WHERE project_name = ? AND assigned_to = ?");
        $stmt->bind_param("ss", $project_name, $name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $projectId = $row['project_id'];
            $assigned_by = $row['assigned_by'];

            // Insert data into tasks table
            $stmt = $conn->prepare("INSERT INTO tasks (user_id, project_id, user_name, task_name, assigned_by, est_time, undrstd_req, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iissssss", $user_id, $projectId, $name, $taskName, $assigned_by, $time, $udrstdReq, $current_date);

            if ($stmt->execute()) {
                echo "<script>alert('Task Added!'); window.location='admin_project_page.php';</script>";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "No project found for the specified user.";
        }
    }
} else {
    header('location: index.php');
}
$conn->close();
?>

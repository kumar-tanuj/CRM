<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
include 'databases/config.php';
$current_date = date("Y-m-d");
if ($_SESSION['SID'] == session_id()) {
if (isset($_POST['viewId'])) {
    $viewId = $_POST['viewId'];

    $stmt = $conn->prepare("SELECT * FROM tasks WHERE project_id = ? AND date = ?");
    $stmt->bind_param("is", $viewId, $current_date);
    $stmt->execute();
    $tasksResult = $stmt->get_result();

    if ($tasksResult->num_rows > 0) {
        $stmtProject = $conn->prepare("SELECT * FROM projects WHERE project_id = ? AND date = ?");
        $stmtProject->bind_param("is", $viewId, $current_date);
        $stmtProject->execute();
        $projectResult = $stmtProject->get_result();
        $project = $projectResult->fetch_assoc();
        
        $serialNumber = 1;
        while ($task = $tasksResult->fetch_assoc()) {
            echo '<h3 class="text-center">Task ' . $serialNumber . '</h3>';
            echo '<table class="table text-center">';
            echo '<tr><th>Project Name</th><td>' . $project['project_name'] . '</td></tr>';
            echo '<tr><th>Task</th><td>' . $task['task_name'] . '</td></tr>';
            echo '<tr><th>Assigned By</th><td>' . $task['assigned_by'] . '</td></tr>';
            echo '<tr><th>Assigned To</th><td>' . $project['assigned_to'] . '</td></tr>';
            echo '</table>';
            $serialNumber++;
        }
    } else {
        echo '<p>No tasks found for this project and date.</p>';
    }
    $stmt->close();
    $tasksResult->close();
} else {
    echo '<p>Error: Project ID not provided.</p>';
}
} else {
    header('location: index.php');
}
$conn->close();
?>

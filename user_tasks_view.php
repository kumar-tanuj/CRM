<?php
session_start();

include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    date_default_timezone_set('Asia/Kolkata');
    $current_date = date("Y-m-d");

    if (isset($_POST['taskId'])) {
        $taskId = $_POST['taskId'];

        $stmt = $conn->prepare("SELECT * FROM tasks WHERE project_id = ? AND date = ? AND user_id = ?");
        $stmt->bind_param("isi", $taskId, $current_date, $user_id);
        $stmt->execute();
        $tasksResult = $stmt->get_result();

        if ($tasksResult->num_rows > 0) {
            while ($task = $tasksResult->fetch_assoc()) {
                echo '<h3 class="text-center">Task Details</h3>';
                echo '<table class="table text-center">';
                echo '<tr><th>Task Name</th><td>' . $task['task_name'] . '</td></tr>';
                echo '<tr><th>Assigned By</th><td>' . $task['assigned_by'] . '</td></tr>';
                echo '<tr><th>Status</th><td>' . $task['status'] . '</td></tr>';
                echo '</table>';
            }
        } else {
            echo '<p>No tasks found for this Project.</p>';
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

<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    date_default_timezone_set('Asia/Kolkata');
    $currentDate = date("Y-m-d");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $taskId = $_POST['taskId'];

        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM tasks WHERE project_id = ? AND date = ?");
        $stmt->bind_param("is", $taskId, $currentDate);
        $stmt->execute();

        $tasksNameResult = $stmt->get_result();

        $serialNumber = 1;
        if ($tasksNameResult->num_rows > 0) {
            $stmtProject = $conn->prepare("SELECT * FROM projects WHERE project_id = ?");
            $stmtProject->bind_param("i", $taskId);
            $stmtProject->execute();
            $projectNameResult = $stmtProject->get_result();
            $projectNameRow = $projectNameResult->fetch_assoc();

            while ($taskNameRow = $tasksNameResult->fetch_assoc()) {

                    echo '<h3 class="text-center">Task ' . $serialNumber . '</h3>';
                    echo '<table class="table text-center">';
                    echo '<tr><th>Project Name</th><td>' . $projectNameRow['project_name'] . '</td></tr>';
                    echo '<tr><th>Task</th><td>' . $taskNameRow['task_name'] . '</td></tr>';
                    echo '<tr><th>Assigned By</th><td>' . $taskNameRow['assigned_by'] . '</td></tr>';
                    echo '<tr><th>Assigned To</th><td>' . $projectNameRow['assigned_to'] . '</td></tr>';
                    echo '</table>';

                    $serialNumber++;
                }
            } else {
        // If no tasks are found for the project and date
        echo '<p>No tasks found for this Project.</p>';
    }
            $stmt->close();
            $tasksNameResult->close();
        } else {
            echo 'No tasks found for this project.';
        }
    
} else {
    header('location: index.php');
}

$conn->close();
?>

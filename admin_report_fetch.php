<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reportId"])) {
    $reportId = $_POST['reportId'];
    $reportNameResult = $conn->query("SELECT * FROM reports WHERE emp_id = $reportId");

    if ($reportNameResult->num_rows > 0) {
        while ($reportNameRow = $reportNameResult->fetch_assoc()) {
            $username = $reportNameRow['user_name'];
            $project = $reportNameRow['project_name'];
            $task = $reportNameRow['task_name'];
            $time = $reportNameRow['time'];
            $test = $reportNameRow['tested'];
            $reportName = $reportNameRow['final_rpt'];

        echo '<table class="table">';
        echo '<tr><th>Employee Name</th><td>' . $username . '</td></tr>';
        echo '<tr><th>Project</th><td>' . $project . '</td></tr>';
        echo '<tr><th>Task</th><td>' . $task . '</td></tr>';
        echo '<tr><th>Time</th><td>' . $time . '</td></tr>';
        echo '<tr><th>Tested</th><td>' . $test . '</td></tr>';
        echo '<tr><th>Report</th><td><p style="text-align: justify; white-space: pre-line;">' . $reportName . '</p></td></tr>';
        echo '</table>';
        }
    } else {
        echo 'No report found.';
    }
} else {
    echo 'Invalid request.';
}
} else {
    header('location: index.php');
}
$conn->close();
?>

<?php
session_start();
include 'databases/config.php';
if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    date_default_timezone_set('Asia/Kolkata');
    $current_date = date("Y-m-d");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $project_name = $_POST["field1"];
        $task = $_POST["field2"];

        if (isset($_POST["hours"]) && isset($_POST["minutes"])) {
            $hours = isset($_POST["hours"]) ? $_POST["hours"] : 0;
            $minutes = isset($_POST["minutes"]) ? $_POST["minutes"] : 0;
            $time = sprintf("%02d Hr : %02d Mnts", $hours, $minutes);

        } elseif (isset($_POST["hours"])) {
            $time = $_POST["hours"] . " hours";
        } elseif (isset($_POST["minutes"])) {
            $time = $_POST["minutes"] . " minutes";
        } else {
            $time = "Not specified";
        }
        
        $test = $_POST["field4"];
        $p_status = isset($_POST["field5"]) ? $_POST["field5"] : null;
        $final_rpt = $_POST["field6"];

        // Escaping user inputs to prevent SQL injection
        $project_name = $conn->real_escape_string($project_name);
        $task = $conn->real_escape_string($task);
        $time = $conn->real_escape_string($time);
        $test = $conn->real_escape_string($test);
        $p_status = $conn->real_escape_string($p_status);
        $final_rpt = $conn->real_escape_string($final_rpt);

        $sql = "INSERT INTO reports (user_id, user_name, project_name, task_name, time, tested, final_rpt, date, status, project_status) VALUES ('$user_id', '$name', '$project_name', '$task', '$time', '$test', '$final_rpt', '$current_date', 'Present', '$p_status')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Report Added Successfully!!'); window.location='user_reports_page.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    $conn->close();
} else {
    header('location: index.php');
}
?>

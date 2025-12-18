<?php
session_start();
include 'databases/config.php';
date_default_timezone_set('Asia/Kolkata');
$current_date = date("Y-m-d");

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $projectName = $conn->real_escape_string($_POST["field1"]);
        $clientName = $conn->real_escape_string($_POST["field2"]);
        $employee = isset($_POST["emp_name"]) ? $_POST["emp_name"] : array();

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

        $priority = $conn->real_escape_string($_POST["field5"]);

        $sqlStatements = array();
        // Fetch user_id for each $employeeName from users table
        foreach ($employee as $employeeName) {
            $employeeName = $conn->real_escape_string($employeeName);
            $userIdQuery = "SELECT id FROM users WHERE name = '$employeeName'";
            $userIdResult = $conn->query($userIdQuery);
            if ($userIdResult->num_rows > 0) {
                while ($row = $userIdResult->fetch_assoc()) {
                    $userId = $row["id"];
                    // Construct SQL query dynamically
                    $sql = "INSERT INTO projects (user_id, project_name, client_name, assigned_by, assigned_to, est_time, priority, date)
                            VALUES ('$userId', '$projectName', '$clientName', '$name', '$employeeName', '$time', '$priority', '$current_date')";
                    $sqlStatements[] = $sql;
                }
            }
        }

        foreach ($sqlStatements as $sql) {
            if ($conn->query($sql) !== TRUE) {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
        echo "<script>alert('Project Added Successfully!'); window.location='admin_project_page.php';</script>";
    }
} else {
    header('location: index.php');
    exit();
}
$conn->close();
?>

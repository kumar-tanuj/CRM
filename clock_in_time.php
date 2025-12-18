<?php
session_start();
include 'databases/config.php';
if (isset($_SESSION['SID']) && $_SESSION['SID'] == session_id()) {
$userId = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['inTime'])) {
    date_default_timezone_set('Asia/Kolkata');
    $currentTime = date('H:i:s'); 
    $current_date = date("Y-m-d");

    $check_sql = "SELECT clock_in_time FROM attendance WHERE user_id = '$userId' AND date = '$current_date'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $response = array("error" => "You have already clocked in for today.");
    } else {

        $insert_sql = "INSERT INTO attendance (user_id, clock_in_time, date) VALUES ('$userId', '$currentTime', '$current_date')";
        
        if ($conn->query($insert_sql) === TRUE) {
            $response = array("success" => "Clock-in time recorded successfully!");
        } else {
            $response = array("error" => "Error: " . $insert_sql . "<br>" . $conn->error);
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
  }
} else {
    header('admin_dashboard.php');
}

$conn->close();
?>

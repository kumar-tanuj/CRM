<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
$current_date = date("Y-m-d");

include 'databases/config.php';

if (isset($_SESSION['SID']) && $_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $userName = $_SESSION["user_name"];

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["outTime"])) {
        $stopTime = date('H:i:s', strtotime($_POST["outTime"])); // Format outTime correctly

        $check_sql = "SELECT clock_out_time FROM attendance WHERE user_id = ? AND date = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("is", $user_id, $current_date_str);
        $current_date_str = strval($current_date);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $row = $check_result->fetch_assoc();
            if ($row['clock_out_time'] === NULL) {
                $update_sql = "UPDATE attendance 
                SET clock_out_time = ?, 
                    total_time = TIME_FORMAT(TIMEDIFF(clock_out_time, clock_in_time), '%H:%i:%s')
                WHERE user_id = ? AND clock_out_time IS NULL 
                ORDER BY clock_in_time DESC 
                LIMIT 1";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("si", $stopTime, $user_id);
                
                if ($update_stmt->execute()) {
                    $response = array("success" => "Clock out successful.");
                    echo json_encode($response);
                } else {
                    $response = array("error" => "Failed to clock out. Please try again. ".$conn->error);
                    echo json_encode($response);
                }
            } else {
                $response = array("error" => "You have already clocked out for today.");
                echo json_encode($response);
            }
         } else {
                $response = array("error" => "No clock in record found for today.");
                echo json_encode($response);
            }
        } else {
            $response = array("error" => "Invalid request.");
            echo json_encode($response);
        }
    } else {
        header('admin_dashboard.php');
    }
    
    $conn->close();
?>

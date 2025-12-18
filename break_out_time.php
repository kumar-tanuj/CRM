<?php
session_start();
include 'databases/config.php';

if (isset($_SESSION['SID']) && $_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["breakOutTime"])) {
        $breakOutTime = $_POST["breakOutTime"];
        
        // Validate break-out time format
        if (empty($breakOutTime) || strtotime($breakOutTime) === false) {
            $response = array("error" => "Invalid break-out time format or empty.");
            echo json_encode($response);
            exit; // Stop execution if validation fails
        }

        date_default_timezone_set('Asia/Kolkata');
        $current_date = date("Y-m-d");
        $break_out_time = date("H:i:s", time());
        $stopTime = date('H:i:s', strtotime($breakOutTime));

        $select_sql = "SELECT break_in_time FROM attendance WHERE user_id = ? AND date = ?";
        $select_stmt = $conn->prepare($select_sql);
        $select_stmt->bind_param("is", $user_id, $current_date);
        $select_stmt->execute();
        $select_result = $select_stmt->get_result();

        if ($select_result->num_rows > 0) {
            $row = $select_result->fetch_assoc();
            if ($row['break_in_time'] != NULL) {
                $break_in_time = $row['break_in_time'];

                $break_in = strtotime($break_in_time);
                $break_out = strtotime($break_out_time);
                $total_break_seconds = $break_out - $break_in;
                $total_break = gmdate("H:i:s", $total_break_seconds);

                $select_out_sql = "SELECT break_out_time FROM attendance WHERE user_id = ? AND date = ?";
                $select_out_stmt = $conn->prepare($select_out_sql);
                $select_out_stmt->bind_param("is", $user_id, $current_date);
                $select_out_stmt->execute();
                $select_out_result = $select_out_stmt->get_result();
                
                if ($select_out_result->num_rows > 0) {
                    $row = $select_out_result->fetch_assoc();
                    if ($row['break_out_time'] === NULL) {
                        $update_sql = "UPDATE attendance SET break_out_time = ?, total_break = ? WHERE user_id = ? AND date = ?";
                        $update_stmt = $conn->prepare($update_sql);
                        $update_stmt->bind_param("ssis", $break_out_time, $total_break, $user_id, $current_date);
                        
                        if ($update_stmt->execute()) {
                            $response = array("success" => "Break-out time recorded successfully!");
                        } else {
                            $response = array("error" => "Error recording break-out time: ".$conn->error);
                        }
                    } else {
                        $response = array("error" => "You have already ended the break timer.");
                    }
                } else {
                    $response = array("error" => "No break-in record found for today.");
                }
            } else {
                $response = array("error" => "You need to start the break timer first.");
            }
        } else {
            $response = array("error" => "No break-in record found for today.");
        }

        header('Content-Type: application/json');
        echo json_encode($response);
    } else {
        $response = array("error" => "Invalid request.");
        echo json_encode($response);
    }
} else {
    header('admin_dashboard.php');
}
$conn->close();
?>

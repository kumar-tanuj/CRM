<?php
session_start();
include 'databases/config.php';

if (isset($_SESSION['SID']) && $_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['breakInTime'])) {
        date_default_timezone_set('Asia/Kolkata');
        $current_date = date("Y-m-d");

        $check_out_sql = "SELECT clock_out_time FROM attendance WHERE user_id = ? AND date = ?";
        $check_out_stmt = $conn->prepare($check_out_sql);
        $check_out_stmt->bind_param("is", $user_id, $current_date_str);
        $current_date_str = strval($current_date);
        $check_out_stmt->execute();
        $check_out_result = $check_out_stmt->get_result();
        if ($check_out_result->num_rows > 0) {
            $row = $check_out_result->fetch_assoc();
            if ($row['clock_out_time'] === NULL) {

        $check_sql = "SELECT break_in_time FROM attendance WHERE user_id = ? AND date = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("is", $user_id, $current_date);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $row = $check_result->fetch_assoc();
            if ($row['break_in_time'] === NULL) {
                $break_in_time = date("H:i:s");
                $update_sql = "UPDATE attendance SET break_in_time = ? WHERE user_id = ? AND date = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("sis", $break_in_time, $user_id, $current_date);
                
                if ($update_stmt->execute()) {
                    echo json_encode(array("success" => "Break in time updated successfully."));
                } else {
                    echo json_encode(array("error" => "Error updating break in time: " . $conn->error));
                }
            } else {
                $response = array("error" => "You have already started the break timer.");
                echo json_encode($response);
            }
        } else {
            $response = array("error" => "No timer record found.");
            echo json_encode($response);
        }
    } else {
        $response = array("error" => "You have already clocked out for today.");
        echo json_encode($response);
    }
}else {
    $response = array("error" => "You have already clocked out for today.");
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

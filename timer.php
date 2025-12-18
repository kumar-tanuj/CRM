<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
$current_date = date("Y-m-d");

include 'databases/config.php';

if (isset($_SESSION['SID']) && $_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];
    $email = $_SESSION["user_email"];
    $pass = $_SESSION["user_password"];
    $role = $_SESSION["user_role"];
    
    $stmt = $conn->prepare("SELECT * FROM attendance WHERE user_id = ? AND date = ?");
    $stmt->bind_param("is", $user_id, $current_date);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $clock_in = strtotime($row['clock_in_time']);
        $break_in = strtotime($row['break_in_time']);
        $total_break = strtotime($row['total_break']);
        $break_out = strtotime($row['break_out_time']);
        $clock_out = strtotime($row['clock_out_time']);
        $total = strtotime($row['total_time']);

        $total_time = 0;

        if ($break_in) {
            $total_time = $break_in - $clock_in;
        } else {
            $crt = time();
            $total_time = $crt - $clock_in;
        }

        if ($break_out) {
            $crt = time();
            $total_time += $crt - $break_out;
        }

        if ($clock_out) {
            $total_time = $clock_out - $clock_in;
        
            if ($break_in && $break_out) {
                $total_time -= ($break_out - $break_in);
            }
        }

        function formatTime($seconds) {
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            $seconds = $seconds % 60;

            return sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);
        }

        $formatted_time = formatTime($total_time);

        echo $formatted_time;
    } else {
        echo "00:00:00";
    }
} else {
    header('admin_dashboard.php');
    exit();
}
$conn->close();
?>

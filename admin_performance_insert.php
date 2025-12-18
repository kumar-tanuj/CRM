<?php
    session_start();
    include 'databases/config.php';
    if ($_SESSION['SID'] == session_id()) {
        $user_id = $_SESSION["user_id"];
        $name = $_SESSION["user_name"];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['submit']) && $_POST['submit'] === 'Submit') {

        include 'databases/config.php';

        // Sanitize and validate input
        $members = isset($_POST["members"]) ? $conn->real_escape_string($_POST["members"]) : "";
        $quality = isset($_POST["quality"]) ? $conn->real_escape_string($_POST["quality"]) : "";
        $quality_comment = isset($_POST["quality_comment"]) ? $conn->real_escape_string($_POST["quality_comment"]) : "";
        $attendance = isset($_POST["attendance"]) ? $conn->real_escape_string($_POST["attendance"]) : "";
        $attendance_comment = isset($_POST["attendance_comment"]) ? $conn->real_escape_string($_POST["attendance_comment"]) : "";
        $communication = isset($_POST["communication"]) ? $conn->real_escape_string($_POST["communication"]) : "";
        $communication_comment = isset($_POST["communication_comment"]) ? $conn->real_escape_string($_POST["communication_comment"]) : "";
        $problem = isset($_POST["problem"]) ? $conn->real_escape_string($_POST["problem"]) : "";
        $problem_comment = isset($_POST["problem_comment"]) ? $conn->real_escape_string($_POST["problem_comment"]) : "";
        $time = isset($_POST["time"]) ? $conn->real_escape_string($_POST["time"]) : "";
        $time_comment = isset($_POST["time_comment"]) ? $conn->real_escape_string($_POST["time_comment"]) : "";
        $cooperative = isset($_POST["cooperative"]) ? $conn->real_escape_string($_POST["cooperative"]) : "";
        $cooperative_comment = isset($_POST["cooperative_comment"]) ? $conn->real_escape_string($_POST["cooperative_comment"]) : "";
        $creativity = isset($_POST["creativity"]) ? $conn->real_escape_string($_POST["creativity"]) : "";
        $creativity_comment = isset($_POST["creativity_comment"]) ? $conn->real_escape_string($_POST["creativity_comment"]) : "";
        $behaviour = isset($_POST["behaviour"]) ? $conn->real_escape_string($_POST["behaviour"]) : "";
        $behaviour_comment = isset($_POST["behaviour_comment"]) ? $conn->real_escape_string($_POST["behaviour_comment"]) : "";
        $project = isset($_POST["project"]) ? $conn->real_escape_string($_POST["project"]) : "";
        $project_comment = isset($_POST["project_comment"]) ? $conn->real_escape_string($_POST["project_comment"]) : "";
        $current_date = date("Y-m-d");

        // Prepare and execute the query
        $stmt_user = $conn->prepare("SELECT id FROM users WHERE name = ?");
        $stmt_user->bind_param("s", $members);
        $stmt_user->execute();
        $result_user = $stmt_user->get_result();
        $row_user = $result_user->fetch_assoc();
        $user_id_member = $row_user['id'];

        $sql = "SELECT * FROM performance WHERE name = ? AND MONTH(date) = MONTH(CURRENT_DATE()) AND YEAR(date) = YEAR(CURRENT_DATE())";
        $stmt_check = $conn->prepare($sql);
        $stmt_check->bind_param("s", $members);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            // Update existing record
            $stmt = $conn->prepare("UPDATE performance SET quality = ?, quality_comment = ?, attendance = ?, attendance_comment = ?, communication = ?, communication_comment = ?, problem = ?, problem_comment = ?, time = ?, time_comment = ?, cooperative = ?, cooperative_comment = ?, creativity = ?, creativity_comment = ?, behaviour = ?, behaviour_comment = ?, project = ?, project_comment = ? WHERE name = ? AND MONTH(date) = MONTH(CURRENT_DATE()) AND YEAR(date) = YEAR(CURRENT_DATE())");
            $stmt->bind_param("ssssssssssssssssssss", $quality, $quality_comment, $attendance, $attendance_comment, $communication, $communication_comment, $problem, $problem_comment, $time, $time_comment, $cooperative, $cooperative_comment, $creativity, $creativity_comment, $behaviour, $behaviour_comment, $project, $project_comment, $members);
        } else {
            // Insert new record
            $stmt = $conn->prepare("INSERT INTO performance (user_id, name, quality, quality_comment, attendance, attendance_comment, communication, communication_comment, problem, problem_comment, time, time_comment, cooperative, cooperative_comment, creativity, creativity_comment, behaviour, behaviour_comment, project, project_comment, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssssssssssssssssss", $user_id_member, $members, $quality, $quality_comment, $attendance, $attendance_comment, $communication, $communication_comment, $problem, $problem_comment, $time, $time_comment, $cooperative, $cooperative_comment, $creativity, $creativity_comment, $behaviour, $behaviour_comment, $project, $project_comment, $current_date);
        }

        if ($stmt->execute()) {
            echo "<script>alert('Performance data inserted successfully'); window.location='admin_performance_page3.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }

        $stmt_user->close();
        $stmt->close();
        $conn->close();
    } else {
        echo "<script>alert('Invalid form submission'); window.location='admin_performance_page.php';</script>";
    }
  } else {
    http_response_code(400);
    echo "Error: Invalid request";
  }
} else {
    header('location: index.php');
    exit();
} 
?>

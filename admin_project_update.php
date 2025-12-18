<?php
session_start();
include 'databases/config.php';
date_default_timezone_set('Asia/Kolkata');
$current_date = date("Y-m-d");

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    if (isset($_POST['projectId'])) {
        $projectId = $_POST['projectId'];

        $sql = "SELECT * FROM projects WHERE project_id = '$projectId'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            echo '<form action="admin_project_edit.php" method="post">';
            echo '<div class="form-group">';
            echo '<label for="project_name">Project Name:</label>';
            echo "<input type='text' class='form-control' name='project_name' value='{$row['project_name']}'>";
            echo '</div>';

            echo '<div class="form-group">';
            echo '<label for="client_name" class="form-label">Client/Contract:</label>';
            echo '<input type="text" class="form-control" name="client_name" value="'.$row['client_name'].'" required>';
            echo '</div>';

            echo '<div class="form-group">';
            echo '<label for="member">Assigned To:</label>';
            echo '<select class="form-control table-change" name="member">';
            echo '<option value="All Members">All Members</option>';
    
            // Fetching members from the database
            $sql_members = "SELECT * FROM members";
            $result_members = $conn->query($sql_members);
    
            if ($result_members->num_rows > 0) {
                while ($row_member = $result_members->fetch_assoc()) {
                    $selected = (in_array($row_member['member_name'], explode(',', $row['assigned_to']))) ? 'selected' : '';
                    echo '<option value="' . $row_member["member_name"] . '" ' . $selected . '>' . $row_member["member_name"] . '</option>';
                }
            }
    
            echo '</select>';
            echo '</div>';

            
$formatted_time = $row['est_time']; 

$hours_part = substr($formatted_time, 0, strpos($formatted_time, "Hr"));
$hours = (int)trim($hours_part);

// Extract minutes
$minutes_part = substr($formatted_time, strpos($formatted_time, ":") + 1, strpos($formatted_time, "Mnts") - strpos($formatted_time, ":") - 1);
$minutes = (int)trim($minutes_part);

// Display the Estimated Time field with preselected values
echo '<div class="form-group">';
echo '<label>Estimated Time:</label>';
echo '<div class="form-row">';
echo '<div class="col">';
echo '<select name="hours" class="form-control mb-2">';
echo '<option value="">--Select Hours--</option>';
for ($i = 0; $i <= 9; $i++) {
    $selected = ($i == $hours) ? 'selected' : '';
    echo "<option value=\"$i\" $selected>$i hour</option>";
}
echo '</select>';
echo '</div>';
echo '<div class="col">';
echo '<select name="minutes" class="form-control mb-2">';
echo '<option value="">--Select Minutes--</option>';
for ($i = 0; $i <= 55; $i += 5) {
    $selected = ($i == $minutes) ? 'selected' : '';
    echo "<option value=\"$i\" $selected>$i minutes</option>";
}
echo '</select>';
echo '</div>';
echo '</div>';
echo '</div>';



            echo '<div class="form-group">';
            echo '<label for="priority">Priority:</label>';
            echo '<select name="priority" class="form-control mb-2">';
            echo '<option value="">--Select--</option>';
            $selectedLow = ($row['priority'] == "Low") ? 'selected' : '';
            $selectedMedium = ($row['priority'] == "Medium") ? 'selected' : '';
            $selectedHigh = ($row['priority'] == "High") ? 'selected' : '';

            echo "<option value='Low' $selectedLow>Low</option>";
            echo "<option value='Medium' $selectedMedium>Medium</option>";
            echo "<option value='High' $selectedHigh>High</option>";
            echo '</select>';
            echo '</div>';
            echo "<input type='hidden' name='projectId' value='$projectId'>"; 
            echo '<button type="submit" name="submit" class="btn btn-primary float-right">Update Task</button>';
            echo '</form>';
        }
    }
} else {
    header('location: index.php');
    exit();
}

$conn->close();

?>

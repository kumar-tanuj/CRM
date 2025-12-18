<?php
session_start();
include 'databases/config.php';
if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $selectedMonth = $_POST['start'];
    $username = $_POST["member"];

    $sql = "SELECT * FROM performance WHERE 1";

    if (!empty($selectedMonth)) {
        $sql .= " AND DATE_FORMAT(date, '%Y-%m') = '$selectedMonth'";
    }

    if ($username !== $name) {
        $sql .= " AND name = '$username'";
    }
 } else {
        $currentMonth = date('Y-m');
        $sql = "SELECT * FROM performance WHERE name = '$name' AND MONTH(date) = MONTH(CURRENT_DATE()) AND YEAR(date) = YEAR(CURRENT_DATE())";
    }


$result = $conn->query($sql);

if ($result === false) {
    die("Error in query: " . $conn->error);
}

if ($result->num_rows > 0) {
    $performance_row = $result->fetch_assoc();
    echo '<p class="btn btn-view">Percentage: 85%</p>';
    echo '<div class=" border custom-shadow">';
        echo '<table class="table">';
        echo '<thead>
            <tr>
                <th>Performance Category</th>
                <th>Rating</th>
                <th>Comments</th>
            </tr>
        </thead>
        <tbody>';
        echo '<tr>
                <td>Quality of Work</td>
                <td>'.$performance_row["quality"].'</td>
                <td>'.$performance_row["quality_comment"].'</td>
            </tr>';
        echo '<tr>
                <td>Attendance & Punctuality</td>
                <td>'.$performance_row["attendance"].'</td>
                <td>'.$performance_row["attendance_comment"].'</td>
            </tr>';
        echo '<tr>
                <td>Communication</td>
                <td>'.$performance_row["communication"].'</td>
                <td>'.$performance_row["communication_comment"].'</td>
            </tr>';
        echo '<tr>
                <td>Problem Solving</td>
                <td>'.$performance_row["problem"].'</td>
                <td>'.$performance_row["problem_comment"].'</td>
            </tr>';
        echo '<tr>
                <td>Time Management</td>
                <td>'.$performance_row["time"].'</td>
                <td>'.$performance_row["time_comment"].'</td>
            </tr>';
        echo '<tr>
                <td>Cooperative & Teamwork</td>
                <td>'.$performance_row["cooperative"].'</td>
                <td>'.$performance_row["cooperative_comment"].'</td>
            </tr>';
        echo '<tr>
                <td>Creativity</td>
                <td>'.$performance_row["creativity"].'</td>
                <td>'.$performance_row["creativity_comment"].'</td>
        </tr>';
        echo '</tr>
        </tbody>
    </table>';
    echo '</div>';
 
} else {
?>
                <div class="border custom-shadow ">
        <form action="admin_performance_insert.php" method="post">

    <table class="table">
        <thead>
            <tr>
                <th>Performance Category</th>
                <th>Rating</th>
                <th>Comments</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Quality of Work</td>
                <td>
                    <select class="form-control" name="quality">
                        <option value="">--Select an option--</option>
                        <option value="Exceeds expectations">Exceeds expectations</option>
                        <option value="Meets expectations">Meets expectations</option>
                        <option value="Needs improvement">Needs improvement</option>
                        <option value="Unacceptable">Unacceptable</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" name="quality_comment" rows="4"></textarea>
                </td>
            </tr>
            <tr>
                <td>Attendance & Punctuality</td>
                <td>
                <select class="form-control" name="attendance">
                    <option value="">--Select an option--</option>
                    <option value="Exceeds expectations">Exceeds expectations</option>
                    <option value="Meets expectations">Meets expectations</option>
                    <option value="Needs improvement">Needs improvement</option>
                    <option value="Unacceptable">Unacceptable</option>
                </select>
                </td>
                <td>
                    <textarea class="form-control" name="attendance_comment" rows="4"></textarea>
                </td>
            </tr>
        <tr>
            <td>Communication</td>
            <td>
            <select class="form-control" name="communication">
                <option value="">--Select an option--</option>
                <option value="Exceeds expectations">Exceeds expectations</option>
                <option value="Meets expectations">Meets expectations</option>
                <option value="Needs improvement">Needs improvement</option>
                <option value="Unacceptable">Unacceptable</option>
            </select>
            </td>
            <td>
                <textarea class="form-control" name="communication_comment" rows="4"></textarea>
            </td>
        </tr>
        <tr>
            <td>Problem Solving</td>
            <td>
            <select class="form-control" name="problem">
                <option value="">--Select an option--</option>
                <option value="Exceeds expectations">Exceeds expectations</option>
                <option value="Meets expectations">Meets expectations</option>
                <option value="Needs improvement">Needs improvement</option>
                <option value="Unacceptable">Unacceptable</option>
            </select>
            </td>
            <td>
                <textarea class="form-control" name="problem_comment" rows="4"></textarea>
            </td>
        </tr>
        <tr>
            <td>Time Management</td>
            <td>
            <select class="form-control" name="time">
                <option value="">--Select an option--</option>
                <option value="Exceeds expectations">Exceeds expectations</option>
                <option value="Meets expectations">Meets expectations</option>
                <option value="Needs improvement">Needs improvement</option>
                <option value="Unacceptable">Unacceptable</option>
            </select>
            </td>
            <td>
                <textarea class="form-control" name="time_comment" rows="4"></textarea>
            </td>
        </tr>
        <tr>
            <td>Cooperative & Teamwork</td>
            <td>
            <select class="form-control" name="cooperative">
                <option value="">--Select an option--</option>
                <option value="Exceeds expectations">Exceeds expectations</option>
                <option value="Meets expectations">Meets expectations</option>
                <option value="Needs improvement">Needs improvement</option>
                <option value="Unacceptable">Unacceptable</option>
            </select>
            </td>
            <td>
                <textarea class="form-control" name="cooperative_comment" rows="4"></textarea>
            </td>
        </tr>
        <tr>
            <td>Creativity</td>
            <td>
            <select class="form-control" name="creativity">
                <option value="">--Select an option--</option>
                <option value="Exceeds expectations">Exceeds expectations</option>
                <option value="Meets expectations">Meets expectations</option>
                <option value="Needs improvement">Needs improvement</option>
                <option value="Unacceptable">Unacceptable</option>
            </select>
            </td>
            <td>
                <textarea class="form-control" name="creativity_comment" rows="4"></textarea>
            </td>
        </tr>
        <tr>
            <td>Behaviour</td>
            <td>
            <select class="form-control" name="behaviour">
                <option value="">--Select an option--</option>
                <option value="Exceeds expectations">Exceeds expectations</option>
                <option value="Meets expectations">Meets expectations</option>
                <option value="Needs improvement">Needs improvement</option>
                <option value="Unacceptable">Unacceptable</option>
            </select>
            </td>
            <td>
                <textarea class="form-control" name="behaviour_comment" rows="4"></textarea>
            </td>
        </tr>
        <tr>
            <td>Project Understanding</td>
            <td>
            <select class="form-control" name="project">
                <option value="">--Select an option--</option>
                <option value="Exceeds expectations">Exceeds expectations</option>
                <option value="Meets expectations">Meets expectations</option>
                <option value="Needs improvement">Needs improvement</option>
                <option value="Unacceptable">Unacceptable</option>
            </select>
            </td>
            <td>
                <textarea class="form-control" name="project_comment" rows="4"></textarea>
            </td>
        </tr>
    </tbody>
</table>
<input type="hidden" id="members" name="members" value="<?php echo htmlspecialchars($username); ?>">
<div class="py-3">
<input type="submit" class="btn view-btn float-right" name="submit" value="Submit">
</div>
    </form>
    </div>
    
<?php
    }
} else {
    header('location: index.php');
} 
$conn->close();
?>

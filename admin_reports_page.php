<?php
session_start();
include 'databases/config.php';
if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    date_default_timezone_set('Asia/Kolkata');
    $current_date = date("Y-m-d");
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>::Reports::</title>
    <link rel="stylesheet" href="css/font-awesome.css" />
    <link rel="stylesheet" href="css/lightbox.css" />
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.css" />
    <link rel="shortcut icon" type="image/icon" href="https://beetlemediagroup.com/wp-content/uploads/2023/07/cropped-fav-icon.png">
    <link rel="stylesheet" href="css/bootstrap-reboot.min.css" />
    <link rel="stylesheet" href="css/bootstrap-grid.min.css" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/custom.css" />
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
.modal_button {
  border: none;
}

.step {
  display: none;
}

.step.active {
  display: block;
}

#submitBtn {
  display: none;
}
.common--modal .modal-body {
    display: block;
}
    </style>
</head>

<body>
    <!-- Vertical navbar -->
    <div class="vertical-nav collapsed" id="sidebar">
        <div class="py-4 px-3">
            <div class="media d-flex align-items-center">
                <div class="media-body">
                    <img src="images/bmg_logo.jpg" class="logo rounded-circle" />
                </div>
            </div>
        </div>

        <ul class="nav mb-0">
            <li class="nav-item">
                <a href="admin_dashboard.php" class="nav-link">
                    <i class="fa fa-th-large fa-fw"></i><span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_tutorial_page.php" class="nav-link">
                    <i class="fa fa-info-circle"></i><span>Tutorials</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_project_page.php" class="nav-link">
                    <i class="fa fa-cubes fa-fw"></i><span>Projects</span>
                </a>
            </li>
            <li class="nav-item active">
                <a href="admin_reports_page.php" class="nav-link">
                    <i class="fa fa-file-text-o fa-fw"></i><span>Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_attendance_page.php" class="nav-link">
                    <i class="fa fa-clock-o fa-fw"></i><span>Attendance</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_performance_page.php" class="nav-link">
                    <i class="fa fa-book" aria-hidden="true"></i><span>Performance</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_leaves_page.php" class="nav-link">
                    <i class="fa fa-sticky-note-o fa-fw"></i><span>Leaves</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_members_page.php" class="nav-link">
                    <i class="fa fa-users" aria-hidden="true"></i>
                    <span>Team Members</span>
                </a>
            </li>
        </ul>
        <div class="nav-item">
            <a href="admin_settings_page.php" class="nav-link">
                <i class="fa fa-cog fa-fw"></i><span>Settings</span>
            </a>
        </div>
    </div>
    
    <div id="content--wrapper" class="collapsed">
        <div class="page--content bg-white">
            <div class="activity--page p-3 invoice--page bg-white">
                <div class="filter--bar">

                    <form method="post">
                        
                        <div class="row align-items-center custom-shadow mb-3 mx-0">
                            <div class="col-sm-3 col-lg-4">
                                <h4 class="page--title">
                                    SUBMIT REPORTS
                                    </h4>
                            </div>
                            <div class="form-group col-sm-4 col-lg-3">
                                <?php
                                
                                $sql = "SELECT * FROM members";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    echo '<select class="form-control table-change" name="member">';
                                    echo '<option value="All Members" ' . (($_POST['member'] === 'All Members') ? 'selected' : '') . '>All Members</option>';

                                    while ($row = $result->fetch_assoc()) {
                                        $selected = ($_POST['member'] == $row["member_name"]) ? 'selected' : '';
                                        echo '<option value="' . $row["member_name"] . '" ' . $selected . '>' . $row["member_name"] . '</option>';
                                    }
                                    echo '</select>';
                                } else {
                                    echo '<h3>No User Found.</h3>';
                                }

                                ?>
                            </div>
                            <div class="form-group col-sm-4 col-lg-4">
                                
                                <input type="text" class="form-control" id="dateRangePicker" name="dateRange" placeholder="Select Date Range" value="<?php echo (!empty($startDate) && !empty($endDate)) ? $startDate . ' - ' . $endDate : ''; ?>" autocomplete="off">

                            </div>
                            <div class="col-sm-1 col-lg-1">
                            <input type="submit" value="View" class="btn viewdata" name="submit">
                            </div>
                        </div>

                    </form>
                </div>

                
                    <form id="myForm" action="admin_reports_add.php" method="post" novalidate>

                        <div class="step active" id="step1">
                            <div class="row add-report-row custom-shadow">
                                <div class="col-lg-2 col-md-3 report-label pt-2">
                                    <label for="field1">Add Report:</label>
                                </div>
                                <div class="col-lg-8 col-md-5 report-input">
                                <?php
                                $stmt = $conn->prepare("SELECT project_name FROM projects WHERE project_id = 1 OR assigned_to = ? AND date = ?");
                                $stmt->bind_param("ss", $name, $current_date);
                                $stmt->execute();
                                $projectNameResult = $stmt->get_result();

                                $result = mysqli_query($conn, $sql);
                                echo '<select class="form-control" id="field1" name="field1" required>';
                                echo "<option value=''>--Select Project--</option>";
                                while ($row = mysqli_fetch_assoc($projectNameResult)) {
                                    echo "<option value='" . $row['project_name'] . "'>" . $row['project_name'] . "</option>";
                                }
                                echo '</select>';
                                ?>
                                </div>
                                <div class="col-lg-2 col-md-4 report-buttons">
                                    <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next " style="float: right;">Next</button>
                                </div>

                                        </div>
                            </div>

                        <div class="step" id="step2">
                            <div class="row add-report-row custom-shadow">
                                <div class="col-lg-2 col-md-3 report-label pt-2">
                                    <label for="field2">Add Report:</label>
                                </div>

                                <div class="col-lg-8 col-md-5 report-input">
                                <?php
                                $stmt = $conn->prepare("SELECT task_name FROM tasks WHERE user_id = ? AND date = ?");
                                $stmt->bind_param("is", $user_id, $current_date);
                                $stmt->execute();
                                $taskNameResult = $stmt->get_result();

                                echo '<select class="form-control" name="field2" id="field2" required>';
                                echo '<option value="">--Select Task--</option>';
                                while ($row = mysqli_fetch_assoc($taskNameResult)) {
                                    echo "<option value='" . $row['task_name'] . "'>" . $row['task_name'] . "</option>";
                                }
                                echo '</select>';
                                $stmt->close();
                                ?>
                                </div>

                                <div class="col-lg-2 col-md-4 report-buttons">                              
                                    <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous" >Previous</button>
                                    <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next " style="float: right;">Next</button>
                                </div>
                            </div>
                          
                            </div>

                        <div class="step" id="step3">
                            <div class="row add-report-row custom-shadow">
                                <div class="col-lg-2 col-md-3 report-label pt-2">
                                <label for="field3">Add Report:</label>
                                </div>

                                <div class="col-lg-4 col-md-2 report-input">
                                <select name="hours"  id="field4" class="form-control">
                                        <option value=''>--Select Hours--</option>
                                            <?php
                                            for ($i = 0; $i <= 1; $i++) {
                                                echo "<option value=\"$i\">$i Hour</option>";
                                            }
                                            for ($i = 2; $i <= 9; $i++) {
                                                echo "<option value=\"$i\">$i Hours</option>";
                                            }
                                            ?>
                                    </select>
                                </div>

                                <div class="col-lg-4 col-md-2 report-input">
                                <select name="minutes" id="field4" class="form-control">
                                        <option value=''>--Select Minutes--</option>
                                            <?php
                                            for ($i = 0; $i <= 55; $i += 5) {
                                                echo "<option value=\"$i\">$i Minutes</option>";
                                            }
                                            ?>
                                    </select>
                                </div>

                                <div class="col-lg-2 col-md-5 report-buttons">
                                <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous" >Previous</button>
                                <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next" style="float: right;">Next</button>
                               </div>
                            </div>
                           
                        </div>

                        <div class="step" id="step4">
                            <div class="row add-report-row custom-shadow">
                                <div class="col-lg-2 col-md-3 report-label pt-2">
                                <label for="field4">Add Report:</label>
                                </div>
                                <div class="col-lg-8 col-md-4 report-input">
                                <select name="field4" id="field4" class="form-control">
                                    <option value="">--Time Tested--</option>
                                    <?php
                                    for ($i = 0; $i <= 1; $i++) {
                                        echo "<option value=\"$i time\">$i Time</option>";
                                    }
                                    for ($i = 2; $i <= 10; $i++) {
                                        echo "<option value=\"$i times\">$i Times</option>";
                                    }
                                    ?>
                                </select>
                                </div>

                                <div class="col-lg-2 col-md-5 report-buttons">
                                <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous" >Previous</button>
                                <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next" style="float: right;">Next</button>
                                </div>
                            </div>
                  
                            </div>
                            
                    <div class="step" id="step5">
                        <div class="row add-report-row custom-shadow">
                            <div class="col-lg-2 col-md-3 report-label pt-2">
                                <label for="field5">Add Report:</label>
                            </div>
                            <div class="col-lg-8 col-md-4 report-input">
                            <select name="field5" class="form-control">
                                <option value="">--Select Status--</option>
                                <option value="Not Started">Not Started</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Completed">Completed</option>
                            </select>
                            </div>
                            <div class="col-lg-2 col-md-5 report-buttons">
                                <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous" >Previous</button>
                                <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next" style="float: right;">Next</button>
                                </div>
                        </div>
                    </div>

                        <div class="step" id="step6">
                            <div class="row add-report-row custom-shadow">
                                <div class="col-lg-2 col-md-3 report-label mb-auto mt-2">
                                <label for="field6">Add Report:</label>
                                </div>
                            
                                <div class="col-lg-8 col-md-4 report-input">
                                <textarea class="form-control" name="field6" id="field6" rows="8" placeholder="--Final Report--"></textarea>
                                </div>
                                <div class="col-lg-2 col-md-5 report-buttons mb-auto mt-1">
                                <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous " >Previous</button>
                                    <button type="button" id="submitBtn" onclick="submitForm()" class="btn btn-submitBtn " style="float: right;">Submit</button>
                            
                                </div>
                            </div>
                            
                            </div>

                    </form>
                    


<?php
$startDate = $current_date;
$endDate = $current_date;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dateRange = $_POST["dateRange"];
    $username = $_POST["member"];

    // Check if dateRange is not empty and has the expected format
    if (!empty($dateRange) && count(explode(' - ', $dateRange)) == 2) {
        list($startDate, $endDate) = explode(' - ', $dateRange);
    }

    echo '<p class="h4 text-center font-color">Report from <b>' . $startDate . '</b> to <b>' . $endDate . '</b></p>';

    $sql = "SELECT * FROM reports WHERE 1";

    if (!empty($startDate) && empty($endDate)) {
        $sql .= " AND date = '$startDate'";
    }

    if (!empty($startDate) && !empty($endDate)) {
        $sql .= " AND date BETWEEN '$startDate' AND '$endDate'";
    }

    if ($username !== 'All Members') {
        $sql .= " AND user_name = '$username'";
    }

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo '<div class="custom-shadow">';
        echo '<table class="table table-bordered">';
        echo '<thead>'; 
        echo '<tr>';
        echo '<th>Name</th>';
        echo '<th>Project Name</th>';
        echo '<th>Task</th>';
        echo '<th>Time</th>';
        echo '<th>Tested</th>';
        echo '<th>Date</th>';
        echo '<th>Status</th>';
        echo '<th>Report</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $row['user_name'] . '</td>';
            echo '<td>' . $row['project_name'] . '</td>';
            echo '<td>' . $row['task_name'] . '</td>';
            echo '<td>' . $row['time'] . '</td>';
            echo '<td>' . $row['tested'] . '</td>';
            echo '<td>' . $row['date'] . '</td>';
            echo '<td>' . $row['status'] . '</td>';
            echo "<td class='text-center'><button class='btn btn-view' onclick='viewModal(" . $row["emp_id"] . ")'>View</button></td>";
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
        
    } else {
        echo '<p class="text-center font-color" style="font-weight:400;">No reports found for this date and user.</p>';
    }
} else {
    $sql = "SELECT * FROM reports WHERE user_name = ? AND date = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ss", $name, $current_date);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        echo '<div class="h2 text-center mb-4 font-color">' . 'TODAY' . "'s" . ' REPORTS' . '</div>';
                        echo '<div class="container-fluid custom-shadow">';
                        echo '<table class="table table-bordered">';
                        echo '<thead>';
                        echo '<tr>';
                        echo '<th>Project Name</th>';
                        echo '<th>Task</th>';
                        echo '<th>Time</th>';
                        echo '<th>Tested</th>';
                        echo '<th>Status</th>';
                        echo '<th>Date</th>';
                        echo '<th>Report</th>';
                        echo '</tr>';
                        echo '</thead>';
                        while ($row = $result->fetch_assoc()) {
                            echo '<tbody>';
                            echo '<tr>';
                            echo '<td>' . $row['project_name'] . '</td>';
                            echo '<td>' . $row['task_name'] . '</td>';
                            echo '<td>' . $row['time'] . '</td>';
                            echo '<td>' . $row['tested'] . '</td>';
                            echo '<td>' . $row['status'] . '</td>';
                            echo '<td>' . $row['date'] . '</td>';
                            echo "<td class='text-center'><button class='btn btn-view' onclick='viewModal(" . $row["emp_id"] . ")'>View</button></td>";
                            echo '</tr>';
                        }
                    }
                    echo '</tbody>
                    </table>';

                    function getPreviousWorkingDays($date, $holidays, $numberOfDays)
                    {
                        $previousWorkingDays = [];

                        for ($i = 0; $i < $numberOfDays; $i++) {
                            $timestamp = strtotime($date);

                            do {
                                $timestamp -= 86400;

                                $dayOfWeek = date('w', $timestamp);
                                $formattedDate = date('Y-m-d', $timestamp);
                            } while ($dayOfWeek == 0 || in_array($formattedDate, $holidays));

                            $previousWorkingDays[] = date('Y-m-d', $timestamp);
                            $date = date('Y-m-d', $timestamp);
                        }

                        return $previousWorkingDays;
                    }

                    $defaultDate = date("Y-m-d");
                    $holidays = ["2024-01-01", "2024-12-25"];

                    $previousWorkingDays = getPreviousWorkingDays($defaultDate, $holidays, 1);

                    foreach ($previousWorkingDays as $previousWorkingDay) {

                        $SQL = "SELECT * FROM reports WHERE member_name = ? AND date = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("ss", $name, $previousWorkingDay);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            echo '<div class="h2 text-center my-4 font-color">LAST DAY REPORT</div>';
                            echo '<div class="custom-shadow">';
                            echo '<h3 class="mb-2 font-color">Reports for ' . $previousWorkingDay . '</h3>';
                            echo '<table class="table table-bordered">';
                            echo '<thead>';
                            echo '<tr>';
                            echo '<th>Project Name</th>';
                            echo '<th>Task</th>';
                            echo '<th>Time</th>';
                            echo '<th>Tested</th>';
                            echo '<th>Status</th>';
                            echo '<th>Date</th>';
                            echo '<th>Report</th>';
                            echo '</tr>';
                            while ($row = $result->fetch_assoc()) {

                                echo '<tr>';
                                echo '<td>' . $row['project_name'] . '</td>';
                                echo '<td>' . $row['task_name'] . '</td>';
                                echo '<td>' . $row['time'] . '</td>';
                                echo '<td>' . $row['tested'] . '</td>';
                                echo '<td>' . $row['status'] . '</td>';
                                echo '<td>' . $row['date'] . '</td>';
                                echo "<td class='text-center'><button class='btn btn-view' onclick='viewModal(" . $row["emp_id"] . ")'>View</button></td>";
                                echo '</tr>';
                            }
                        } else {
                            echo '<p class="text-center font-color" style="font-weight:400;">No Report found for Last Working Day.</p>';
                        }
                    }
                    echo '</tbody>
                    </table>';
                    echo '</div>';
        }
?>
                            


            </div>
        </div>
    </div>

       
    <!--Report View Modal -->
    <div class="modal fade" id="reportModal" tabindex="-1" role="dialog" aria-labelledby="reportModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header font-color">
                    <h4 class="modal-title m-auto font-weight-bold" id="reportModalLabel">Report View</h4>
                </div>
                <div class="modal-body font-color">
                    <!-- Display report details here -->
                    <div id="reportDetails"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modal" data-dismiss="modal">Okay</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        function nextStep() {
            if (currentStep < 6) {
                document.getElementById(`step${currentStep}`).classList.remove('active');
                currentStep++;
                document.getElementById(`step${currentStep}`).classList.add('active');
            }
            if (currentStep > 5) {
                document.getElementById('submitBtn').style.display = 'inline-block';
            } else {
                document.getElementById('submitBtn').style.display = 'none';
            }
        }
        function prevStep() {
            if (currentStep > 1) {
                document.getElementById(`step${currentStep}`).classList.remove('active');
                currentStep--;
                document.getElementById(`step${currentStep}`).classList.add('active');
            }
            if (currentStep > 1) {
                document.getElementById('submitBtn').style.display = 'none';
            }
        }
        function showSubmit() {
            document.getElementById('submitBtn').style.display = 'inline-block';
        }
        function submitForm() {
    // Assuming your form has an ID of "myForm"
    var form = document.getElementById('myForm');

    if (form.checkValidity()) {
        form.submit();
    } else {
        alert('Form Not Submits!');
    }
}

        var currentUrl = window.location.href;

var navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(function(link) {
    if (link.href === currentUrl) {
        link.classList.add('active');
    }
});
</script>

    <script>
        function viewModal(reportId) {
            $.ajax({
                type: "POST",
                url: "admin_report_fetch.php",
                data: {
                    reportId: reportId
                },
                success: function(response) {
                    document.getElementById('reportDetails').innerHTML = response;
                    $('#reportModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.log("Error fetching report details: " + error);
                }
            });
        }
        
        $(document).ready(function () {
        $('#dateRangePicker').daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            }
        });

        $('#dateRangePicker').on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
        });

        $('#dateRangePicker').on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
        });
    });
    </script>

    
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="js/lightbox.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#dateRangePicker').daterangepicker({
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                }
            });

            $('#dateRangePicker').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
            });

            $('#dateRangePicker').on('cancel.daterangepicker', function (ev, picker) {
                $(this).val('');
            });
        });
    </script>
</body>

</html>

<?php
} else {
    header('location: index.php');
}

$conn->close();
?>

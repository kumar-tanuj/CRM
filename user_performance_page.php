<?php
    session_start();
    include 'databases/config.php';
    if ($_SESSION['SID'] == session_id()) {
        $user_id = $_SESSION["user_id"];
        $name = $_SESSION["user_name"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>::Performance::</title>
    <link rel="stylesheet" href="css/font-awesome.css" />
    <link rel="stylesheet" href="css/lightbox.css" />
    <link rel="stylesheet" href="css/daterangepicker.css" />
    <link rel="stylesheet" href="css/bootstrap-reboot.min.css" />
    <link rel="stylesheet" href="css/bootstrap-grid.min.css" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="shortcut icon" type="image/icon" href="https://beetlemediagroup.com/wp-content/uploads/2023/07/cropped-fav-icon.png">
    <link rel="stylesheet" href="css/custom.css" />
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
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
                <a href="user_dashboard.php" class="nav-link">
                    <i class="fa fa-th-large fa-fw"></i><span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user_project_page.php" class="nav-link">
                    <i class="fa fa-cubes fa-fw"></i><span>Projects</span>
                </a>
            </li>
            <li class="nav-item">
                    <a href="user_tutorial_page.php" class="nav-link">
                        <i class="fa fa-info-circle"></i><span>Tutorials</span>
                    </a>
                </li>
            <li class="nav-item">
                <a href="user_reports_page.php" class="nav-link">
                    <i class="fa fa-file-text-o fa-fw"></i><span>Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user_attendance_page.php" class="nav-link">
                    <i class="fa fa-clock-o fa-fw"></i><span>Attendance</span>
                </a>
            </li>
            <li class="nav-item active">
                    <a href="user_performance_page.php" class="nav-link">
                    <i class="fa fa-book" aria-hidden="true"></i><span>Performance</span>
                    </a>
                </li>
            <li class="nav-item">
                <a href="user_leaves_page.php" class="nav-link">
                    <i class="fa fa-sticky-note-o fa-fw"></i><span>Leaves</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user_members_page.php" class="nav-link">
                    <i class="fa fa-users" aria-hidden="true"></i>
                    <span>Team Members</span>
                </a>
            </li>
        </ul>
        <div class="nav-item">
            <a href="user_settings_page.php" class="nav-link">
                <i class="fa fa-cog fa-fw"></i><span>Settings</span>
            </a>
        </div>
    </div>
    <div id="content--wrapper" class="collapsed">
        <div class="page--content">
            <div class="new--project--page projects--grid">
                <div class="projects--list">
                       <div class="row align-items-center mb-3 custom-shadow mx-0">
                            <div class="col-sm-6 col-lg-9">
                                <h3 class="page--title">PERFORMANCE</h3>
                            </div>
                            <div class="form-group mb-0 col-sm-6 col-lg-3">
                            <?php
                            $name = mysqli_real_escape_string($conn, $name);
                            $sql = "SELECT * FROM members WHERE member_name = '$name'";
                            $result = $conn->query($sql);
                            if ($result === false) {
                                die("Error in query: " . $conn->error);
                            }
                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                echo '<span class="form-control">' . htmlspecialchars($row["member_name"]) . '</span>';
                            } else {
                                echo '<h3>No User Found.</h3>';
                            }
                            ?>
                        </div>
                    </div>

<?php
$currentMonth = date('Y-m');
$firstDayOfMonth = date('Y-m-01');
$totalDaysInMonth = date('t', strtotime($currentMonth));
$yesterday = date('Y-m-d', strtotime('yesterday')); 
$currentDay = date('j');
$totalSundays = 0;
$totalWorkingDays = 0;

for ($day = 1; $day <= $totalDaysInMonth; $day++) {
    $date = new DateTime("$currentMonth-$day");
    $dayOfWeek = $date->format('N');
    if ($dayOfWeek <= 7) { 
        $totalWorkingDays++;
    }
}
for ($day = 1; $day <= $currentDay; $day++) {
    $date = new DateTime("$currentMonth-$day");
    $dayOfWeek = $date->format('N'); 
    
    if ($dayOfWeek == 7) { 
        $totalSundays++;
    }
}

$result = $conn->query("SELECT * FROM reports WHERE user_id = '$user_id' AND DATE_FORMAT(date, '%Y-%m') = '$currentMonth'");

if ($result === false) {
    die("Error in query: " . $conn->error);
}


if ($result->num_rows > 0) {

    $attendance_result = $conn->query("SELECT * FROM attendance WHERE user_id = '$user_id' AND DATE_FORMAT(date, '%Y-%m') = '$currentMonth'");

    if ($attendance_result === false) {
        die("Error in query: " . $conn->error);
    }

    $attendance_data = array();
    while ($attendance_row = $attendance_result->fetch_assoc()) {
        $attendance_data[$attendance_row['date']] = $attendance_row;
    }

    $attendancePercentage = (($result->num_rows + $totalSundays) / 31) * 100;
    
    echo "<div class='d-flex justify-content-between'>
    <p class='base-color'>Performance 100%</p>
    <p class='base-color'>Attendance: " . number_format($attendancePercentage, 2) . "%</p>
    </div>";

    echo '<div class="performancepage-custom-shadow">';
    echo '<table class="table table-bordered">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Date</th>';
    echo '<th>Status</th>';
    echo '<th>Punctuality</th>';
    echo '<th>Project Understanding</th>';
    echo '<th>Tested</th>';
    echo '<th>Time Consumed</th>';
    echo '<th>Quality Work</th>';
    echo '<th>Behavior</th>';
    echo '<th>Responsibility</th>';
    echo '<th>Clock In Time</th>';
    echo '<th>Clock Out Time</th>';
    echo '<th>Total Time</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    $currentDate = $firstDayOfMonth;
    while ($currentDate <= $yesterday) {
        $dayOfWeek = date('N', strtotime($currentDate));
        $formattedDate = date('Y-m-d', strtotime($currentDate));
        
        if ($dayOfWeek == 7) {
            echo '<tr>';
            echo '<td>' . date("l, j F", strtotime($formattedDate)) . '</td>';
            echo '<td class="bg-warning text-white font-weight-bold">Weekly Off</td>';
            for ($i = 0; $i < 10; $i++) {
                echo '<td>N/A</td>';
            }
            echo '</tr>';
        } else {
    
            $reportFound = false;
            $result->data_seek(0);
            while ($row = $result->fetch_assoc()) {
                if ($row['date'] == $formattedDate) {
                    echo '<tr>';
                    echo '<td>' . date("l, j F", strtotime($formattedDate)) . '</td>';
                    $leave_result = $conn->query("SELECT * FROM leave_applications WHERE user_name = '$name' AND start_date <= '$formattedDate' AND end_date >= '$formattedDate'");

                    if ($leave_result === false) {
        die("Error in query: " . $conn->error);
    }
    
    if ($leave_result->num_rows > 0) {
        $leave_row = $leave_result->fetch_assoc();
        
        if ($leave_row['leave_type'] == 'short leave') {
            echo '<td class="bg-success text-white font-weight-bold">' . ucfirst($leave_row['leave_type']) . '</td>';
        } elseif ($leave_row['leave_type'] == 'half day leave') {
            echo '<td class="bg-secondary text-white font-weight-bold">' . ucfirst($leave_row['leave_type']) . '</td>';
        } else {
            echo '<td>Present</td>';
        }
    } else {
        echo '<td>Present</td>';
    }
                    $punch_result = $conn->query("SELECT * FROM reports WHERE user_id = '$user_id' AND date = '$formattedDate'");

                    if ($punch_result === false) {
                        die("Error in query: " . $conn->error);
                    }
                    if ($punch_result->num_rows > 0) {
                        $punch_row = $punch_result->fetch_assoc();
                        echo '<td>1</td>';
                    } else {
                        echo '<td>N/A</td>';
                    }
                    $undrstd_result = $conn->query("SELECT undrstd_req FROM tasks WHERE user_id = '$user_id' AND date = '$formattedDate'");

                    if ($undrstd_result === false) {
                        die("Error in query: " . $conn->error);
                    }
                    if ($undrstd_result->num_rows > 0) {
                        $undrstd_row = $undrstd_result->fetch_assoc();
                        echo '<td>' . $undrstd_row['undrstd_req'] . '</td>';
                    } else {
                        echo '<td>N/A</td>';
                    }
                    echo '<td>' . $row['tested'] . '</td>';
                    echo '<td>' . $row['time'] . '</td>';
                    $qlty_result = $conn->query("SELECT * FROM reports WHERE user_id = '$user_id' AND date = '$formattedDate'");

                    if ($qlty_result === false) {
                        die("Error in query: " . $conn->error);
                    }
                    if ($qlty_result->num_rows > 0) {
                        $qlty_row = $qlty_result->fetch_assoc();
                        echo '<td>1</td>';
                    } else {
                        echo '<td>N/A</td>';
                    }
                    $beh_result = $conn->query("SELECT * FROM reports WHERE user_id = '$user_id' AND date = '$formattedDate'");

                    if ($beh_result === false) {
                        die("Error in query: " . $conn->error);
                    }
                    if ($beh_result->num_rows > 0) {
                        $beh_row = $beh_result->fetch_assoc();
                        echo '<td>1</td>';
                    } else {
                        echo '<td>N/A</td>';
                    }
                    $resp_result = $conn->query("SELECT * FROM reports WHERE user_id = '$user_id' AND date = '$formattedDate'");

                    if ($resp_result === false) {
                        die("Error in query: " . $conn->error);
                    }
                    if ($resp_result->num_rows > 0) {
                        $resp_row = $resp_result->fetch_assoc();
                        echo '<td>1</td>';
                    } else {
                        echo '<td>N/A</td>';
                    }
                    if (isset($attendance_data[$formattedDate])) {
                        $attendance_row = $attendance_data[$formattedDate];
                        echo '<td>' . date('h:i:s A', strtotime($attendance_row['clock_in_time'])) . '</td>';
                        echo '<td>' . date('h:i:s A', strtotime($attendance_row['clock_out_time'])) . '</td>';
                        echo '<td>' . $attendance_row['total_time'] . '</td>';
                    } else {
                        for ($i = 0; $i < 3; $i++) {
                            echo '<td>N/A</td>';
                        }
                    }
                    
                    echo '</tr>';
                    $reportFound = true;
                    break;
                }
            }
            if (!$reportFound) {
                echo '<tr>';
                echo '<td>' . date("l, j F", strtotime($formattedDate)) . '</td>';
                    $leave_result = $conn->query("SELECT * FROM leave_applications WHERE user_name = '$name' AND start_date <= '$formattedDate' AND end_date >= '$formattedDate'");

                if ($leave_result === false) {
                    die("Error in query: " . $conn->error);
                }
                
                if ($leave_result->num_rows > 0) {
                    $leave_row = $leave_result->fetch_assoc();
                    
                    if ($leave_row['leave_type'] == 'full day leave') {
                        echo '<td class="bg-danger text-white font-weight-bold">' . ucfirst($leave_row['leave_type']) . '</td>';
                    } else {
                        echo '<td class="bg-danger text-white font-weight-bold">Absent</td>';
                    }
                } else {
                    echo '<td class="bg-danger text-white font-weight-bold">Absent</td>';
                }
                for ($i = 0; $i < 10; $i++) {
                    echo '<td>N/A</td>';
                }
                echo '</tr>';
            }
        }
        

        $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
} else {
    echo '<p class="text-center">No reports found for the current month.</p>';
}

?>

            </div>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="js/lightbox.js"></script>
    <script src="js/select-js.js"></script>
    <script>
        // Fancybox Config
        $('[data-fancybox="gallery"]').fancybox({
            buttons: [
                //"zoom",
                "fullScreen",
                "close"
            ],
            loop: true,
            protect: false
        });

        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });

        $(document).ready(function () {
            $("#date--range, #date--range2, #date--range1").daterangepicker(
                {},
                function (start, end, label) {
                    let startDate = start.format("DD-MM-YYYY").toString();
                    let endDate = end.format("DD-MM-YYYY").toString();

                    // document.getElementById("startDate").innerHTML =
                    //     "Start date: " + startDate;
                    // document.getElementById("endDate").innerHTML = "End date: " + endDate;

                }
            );
        });

        $( function() {
            $( "#sortable" ).sortable();
        } );
   
        $(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar, #content--wrapper').toggleClass('collapsed');
            });
        });

        $(function () {
            $('.collapse--div').on('click', function () {
                $('.projects--list').addClass('collapse--panel');
            });
        });

        $(function () {
            $('.close--tasks').on('click', function () {
                $('.projects--list').removeClass('collapse--panel');
            });
        });

        $(function () {
            $('.start--timer').on('click', function () {
                $(this).toggleClass('start-stop');
            });
        });

        $(function () {
            $('.add-descrp').on('click', function () {
                $('.text--editor').toggleClass('show--editor');
            });
        });

        $(function () {
            $('.add-subtask').on('click', function () {
                $('.subtask--editor').toggleClass('show--editor');
            });
        });

        $('select').select2({
            selectOnClose: true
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

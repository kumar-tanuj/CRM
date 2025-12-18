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
    <title>::Attendance::</title>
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
        <a href="admin_dashboard.php" class="nav-link">
            <i class="fa-solid fa-house"></i><span>Dashboard</span>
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
    <li class="nav-item">
        <a href="admin_reports_page.php" class="nav-link">
            <i class="fa fa-file-text-o fa-fw"></i><span>Reports</span>
        </a>
    </li>
    <li class="nav-item active">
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
            <i class="fa fa-users" aria-hidden="true"></i><span>Team Members</span>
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
        <div class="page--content">
            <div class="new--project--page projects--grid">
                <div class="projects--list">
                <form method="post">
                        <div class="row align-items-center custom-shadow mx-0 mb-3">
                            <div class="col-lg-3">
                                <h3 class="page--title">ATTENDANCE</h3>
                            </div>
                            <div class="form-group mb-0 col-lg-4">
                            <?php
                                $sql = "SELECT * FROM members WHERE member_name != '" . $_SESSION['user_name'] . "'";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    echo '<select class="form-control table-change" name="member">';
                                    echo '<option value="' . $name . '" ' . $selected . '>' . $name . '</option>';
                                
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
                            <div class="form-group mb-0 col-lg-4">
                                <?php
                                $selectedMonth = isset($_POST['start']) ? $_POST['start'] : date('Y-m');
                                ?>
                                <input type="month" class="form-control" id="start" name="start" value="<?php echo htmlspecialchars($selectedMonth); ?>">
                            </div>

                            <div class="mb-0 col-lg-1">
                                <input type="submit" value="View" class="btn viewdata" name="submit">
                            </div>
                        </div>
                    </form>
                    <?php

if (isset($_POST['submit'])) {
    $selectedMonth = $_POST['start'];
    $username = $_POST["member"];

    $sql = "SELECT * FROM reports WHERE 1";

    if (!empty($selectedMonth)) {
        $sql .= " AND DATE_FORMAT(date, '%Y-%m') = '$selectedMonth'";
    }

    if ($username !== 'All Members') {
        $sql .= " AND user_name = '$username'";
    }
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $serialNumber = 1;
        $totalWorkingDays = date('t', strtotime($selectedMonth));
        $numSundays = 0;
        $firstDayOfMonth = date('Y-m-01', strtotime($selectedMonth));
        $lastDayOfMonth = date('Y-m-t', strtotime($selectedMonth));
        $currentDate = $firstDayOfMonth;

        
        while ($currentDate <= $lastDayOfMonth) {
            if (date('N', strtotime($currentDate)) == 7) { 
                $numSundays++;
            }
            $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
        }

        $workingDaysExcludingSundays = $totalWorkingDays - $numSundays;
        $attendancePercentage = ($result->num_rows / 31) * 100;
        echo "<div class='d-flex justify-content-between'>
        <p class='base-color'>Performance 100%</p>
        <p class='base-color'>Attendance: " . number_format($attendancePercentage, 2) . "%</p>
        </div>";
        echo "<div class='custom-shadow'>";
        echo '<table class="table table-bordered">';
        echo '<thead>';
        echo '<tr>';
        echo '<th>#</th>';
        echo '<th>Date</th>';
        echo '<th>Name</th>';
        echo '<th>Status</th>';
        echo '<th>Tested</th>';
        echo '<th>Time</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        $isCurrentMonth = date('Y-m', strtotime($selectedMonth)) === date('Y-m');

        $firstDayOfMonth = date('Y-m-01', strtotime($selectedMonth));
        if ($isCurrentMonth) {
            $lastDayOfMonth = date('Y-m-d', strtotime('yesterday')); // Last day is yesterday for current month
        } else {
            $lastDayOfMonth = date('Y-m-t', strtotime($selectedMonth)); // Last day of selected month
        }
        $currentDate = $firstDayOfMonth;
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        
        while ($currentDate <= $yesterday && $currentDate <= $lastDayOfMonth) { // Iterate until yesterday
            $dayOfWeek = date('N', strtotime($currentDate));

            if ($dayOfWeek == 7) { // Sunday
                echo '<tr>';
                echo '<td>' . $serialNumber . '</td>';
                echo '<td>' . date("l, j F", strtotime($currentDate)) . '</td>';
                echo '<td>Weekly Off</td>';
                echo '<td>Weekly Off</td>';
                echo '<td>N/A</td>';
                echo '<td>N/A</td>';
                echo '</tr>';
                $serialNumber++;
            } else {
                // Check if a report exists for the current day (present) or not (absent)
                $reportFound = false;
                $result->data_seek(0); // Reset result pointer
                while ($row = $result->fetch_assoc()) {
                    if ($row['date'] == $currentDate) {
                        echo '<tr>';
                        echo '<td>' . $serialNumber . '</td>';
                        echo '<td>' . date("l, j F", strtotime($currentDate)) . '</td>';
                        echo '<td>' . $row['user_name'] . '</td>';
                        echo '<td>' . $row['status'] . '</td>';
                        echo '<td>' . $row['tested'] . '</td>';
                        echo '<td>' . $row['time'] . '</td>';
                        echo '</tr>';
                        $reportFound = true;
                        $serialNumber++;
                        break;
                    }
                }
                if (!$reportFound) {
                    echo '<tr>';
                    echo '<td>' . $serialNumber . '</td>';
                    echo '<td>' . date("l, j F", strtotime($currentDate)) . '</td>';
                    echo '<td>N/A</td>';
                    echo '<td>Absent</td>';
                    echo '<td>N/A</td>';
                    echo '<td>N/A</td>';
                    echo '</tr>';
                    $serialNumber++;
                }
            }
            // Move to the next day
            $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    } else {
        echo '<p class="text-center font-color" style="font-weight:400;">No reports found for this date and user.</p>';
    }
} else {
    $currentMonth = date('Y-m');
    $totalWorkingDays = date('t', strtotime($currentMonth));

// Counting Sundays in the current month
$numSundays = 0;
$firstDayOfMonth = date('Y-m-01');
$yesterday = date('Y-m-d', strtotime('yesterday'));
$currentDate = $firstDayOfMonth;

while ($currentDate <= $yesterday) {
    if (date('N', strtotime($currentDate)) == 7) { // 7 represents Sunday
        $numSundays++;
    }
    $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
}

$workingDaysExcludingSundays = $totalWorkingDays - $numSundays;

$result = $conn->query("SELECT * FROM reports WHERE user_id = '$user_id' AND DATE_FORMAT(date, '%Y-%m') = '$currentMonth'");

if ($result === false) {
    die("Error in query: " . $conn->error);
}

if ($result->num_rows > 0) {
    $serialNumber = 1;
    $totalWorkingDays = date('t', strtotime($selectedMonth));
    $numSundays = 0;
    $firstDayOfMonth = date('Y-m-01', strtotime($selectedMonth));
    $lastDayOfMonth = date('Y-m-t', strtotime($selectedMonth));
    $currentDate = $firstDayOfMonth;

    // Counting Sundays in the selected month
    while ($currentDate <= $lastDayOfMonth) {
        if (date('N', strtotime($currentDate)) == 7) { // 7 represents Sunday
            $numSundays++;
        }
        $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
    }

    $workingDaysExcludingSundays = $totalWorkingDays - $numSundays;
    echo "<div class='d-flex justify-content-between'>
        <p class='base-color'>Performance 100%</p>
        <p class='base-color'>Attendance: " . number_format($attendancePercentage, 2) . "%</p>
        </div>";
        echo "<div class='custom-shadow'>";
    echo '<table class="table table-bordered">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>#</th>';
    echo '<th>Date</th>';
    echo '<th>Name</th>';
    echo '<th>Status</th>';
    echo '<th>Tested</th>';
    echo '<th>Time</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    // Loop through each day of the month until yesterday
    $currentDate = $firstDayOfMonth;
    while ($currentDate <= $yesterday) {
        $dayOfWeek = date('N', strtotime($currentDate));
        $formattedDate = date('Y-m-d', strtotime($currentDate));
        
        // Check if the current day is Sunday (weekly off)
        if ($dayOfWeek == 7) {
            echo '<tr>';
            echo '<td>' . $serialNumber . '</td>';
            echo '<td>' . date("l, j F", strtotime($currentDate)) . '</td>';
            echo '<td>Weekly Off</td>';
            echo '<td>Weekly Off</td>';
            echo '<td>N/A</td>';
            echo '<td>N/A</td>';
            echo '</tr>';
            $serialNumber++;
        } else {
            // Check if a report exists for the current day (present) or not (absent)
            $reportFound = false;
            $result->data_seek(0); // Reset result pointer
            while ($row = $result->fetch_assoc()) {
                if ($row['date'] == $formattedDate) {
                    echo '<tr>';
                    echo '<td>' . $serialNumber . '</td>';
                    echo '<td>' . date("l, j F", strtotime($formattedDate)) . '</td>';
                    echo '<td>' . $row['user_name'] . '</td>';
                    echo '<td>Present</td>'; // Assuming there's a report, so the status is "Present"
                    echo '<td>' . $row['tested'] . '</td>';
                    echo '<td>' . $row['time'] . '</td>';
                    echo '</tr>';
                    $serialNumber++;
                    $reportFound = true;
                    break;
                }
            }
            if (!$reportFound) {
                echo '<tr>';
                echo '<td>' . $serialNumber . '</td>';
                echo '<td>' . date("l, j F", strtotime($formattedDate)) . '</td>';
                echo '<td>N/A</td>';
                echo '<td>Absent</td>';
                echo '<td>N/A</td>';
                echo '<td>N/A</td>';
                echo '</tr>';
                $serialNumber++;
            }
        }
        
        // Move to the next day
        $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
} else {
    echo '<p class="text-center font-color" style="font-weight:400;">No reports found for the current month.</p>';
}
}
                    ?>
                </div>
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
        /////
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });
        //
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
    exit();
} 
$conn->close();
?>

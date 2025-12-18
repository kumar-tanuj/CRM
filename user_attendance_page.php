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
    <title>::ATTENDANCE::</title>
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
            <li class="nav-item active">
                <a href="user_attendance_page.php" class="nav-link">
                    <i class="fa fa-clock-o fa-fw"></i><span>Attendance</span>
                </a>
            </li>
            <li class="nav-item">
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
                       <div class="row align-items-center custom-shadow mx-0 mb-3">
                            <div class="col-sm-6 col-lg-9 p-0">
                                <h3 class="page--title">ATTENDANCE</h3>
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
$current_month = date("m");
$current_year = date("Y");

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


// SQL query to select attendance records for the current month and the specific user
$sql = "SELECT * FROM attendance WHERE user_id = '$user_id' AND MONTH(date) = '$current_month' AND YEAR(date) = '$current_year'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<div class='custom-shadow'>";
    echo "<table class='table table-bordered'>
            <thead>
            <tr>
                <th>Date</th>
                <th>Status</th>
                <th>Clock In Time</th>
                <th>Leave</th>
                <th>Clock Out Time</th>
                <th>Total Working Hours</th>
            </tr>
            </thead>";

    $currentDate = $firstDayOfMonth;
    while ($currentDate <= $yesterday) {
        $dayOfWeek = date('N', strtotime($currentDate));
        $formattedDate = date('Y-m-d', strtotime($currentDate));

        // Check if the current day is Sunday (weekly off)
        if ($dayOfWeek == 7) {
            echo '<tr>';
            echo '<td>' . date("l, j F", strtotime($formattedDate)) . '</td>';
            echo '<td>Weekly Off</td>';
            echo '<td>N/A</td>';
            echo '<td>N/A</td>';
            echo '<td>N/A</td>';
            echo '<td>N/A</td>';
            echo '</tr>';
        } else {
            // Check if a report exists for the current day (present) or not (absent)
            $reportFound = false;
            $result->data_seek(0); // Reset result pointer
            while ($row = $result->fetch_assoc()) {
                $leaveType = !empty($row["leave_type"]) ? $row["leave_type"] : "N/A";
                if ($row['date'] == $formattedDate) {
                    echo '<tr>';
                    echo '<td>' . date("l, j F", strtotime($formattedDate)) . '</td>';
                    echo '<td>Present</td>'; // Assuming there's a report, so the status is "Present"
                    echo '<td>' . $row['clock_in_time'] . '</td>';
                    echo '<td>' . $leaveType . '</td>';
                    echo '<td>' . $row['clock_out_time'] . '</td>';
                    echo '<td>' . $row['total_time'] . '</td>';
                    echo '</tr>';
                    $reportFound = true;
                    break;
                }
            }
            if (!$reportFound) {
                echo '<tr>';
                echo '<td>' . date("l, j F", strtotime($formattedDate)) . '</td>';
                echo '<td>Absent</td>';
                echo '<td>N/A</td>';
                echo '<td>N/A</td>';
                echo '<td>N/A</td>';
                echo '<td>N/A</td>';
                echo '</tr>';
            }
        }

        // Move to the next day
        $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
    }
    echo "</table>";
    echo "</div>";
} else {
    echo "<p class='font-color' style='font-weight:400;'>No attendance records found for the This month.</p>";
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
} 
$conn->close();
?>

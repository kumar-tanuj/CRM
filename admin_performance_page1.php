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
<style>
     table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
            vertical-align: top;
        }
        th:nth-child(1) {
            width: 25%;
        }
        th:nth-child(2) {
            width: 25%;
        }
        th:nth-child(3) {
            width: 50%;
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
                    <i class="fa-solid fa-house"></i><span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_project_page.php" class="nav-link">
                    <i class="fa fa-cubes fa-fw"></i><span>Projects</span>
                </a>
            </li>
            <li class="nav-item">
                    <a href="admin_tutorial_page.php" class="nav-link">
                        <i class="fa fa-info-circle"></i><span>Tutorials</span>
                    </a>
                </li>
            <li class="nav-item">
                <a href="admin_reports_page.php" class="nav-link">
                    <i class="fa fa-file-text-o fa-fw"></i><span>Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_attendance_page.php" class="nav-link">
                    <i class="fa fa-clock-o fa-fw"></i><span>Attendance</span>
                </a>
            </li>
            <li class="nav-item active">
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
        <div class="page--content">
            <div class="new--project--page projects--grid">
                <div class="projects--list">
                <form method="post" class="mb-2">
                        <div class="row align-items-center mx-0 mb-3 custom-shadow">
                            <div class="col-lg-3">
                                <h3 class="page--title">PERFORMANCE</h3>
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

                            <div class="form-group mb-0 col-lg-1">
                                <input type="submit" value="View" class="btn view-btn" name="submit">
                            </div>
                        </div>
                    </form>
                    <?php

if (isset($_POST['submit'])) {
    // Handle form submission
    $selectedMonth = $_POST['start'];
    $username = $_POST["member"];

    // Construct SQL query based on form inputs
    $sql = "SELECT * FROM performance WHERE 1";

    if (!empty($selectedMonth)) {
        $sql .= " AND DATE_FORMAT(date, '%Y-%m') = '$selectedMonth'";
    }

    if ($username !== $name) {
        $sql .= " AND name = '$username'";
    }
} else {
    // If form not submitted, show data for current month and user
    $currentMonth = date('Y-m');
    $sql = "SELECT * FROM performance WHERE name = '$name' AND MONTH(date) = MONTH(CURRENT_DATE()) AND YEAR(date) = YEAR(CURRENT_DATE())";
}

// Execute SQL query
$result = $conn->query($sql);

if ($result === false) {
    die("Error in query: " . $conn->error);
}

    if ($result->num_rows > 0) {
        $performance_row = $result->fetch_assoc();
        echo "<div class='d-flex justify-content-end'>
                <p class='btn btn-view'>Monthly Performance: 85%</p>
            </div>";
        echo '<table class="table">';
        echo '<thead class="bg-secondary">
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
    } else {
?>
        <form action="admin_performance_insert.php" method="post">
    <table class="table">
        <thead class="bg-secondary">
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
    </tbody>
</table>
<input type="submit" class="btn btn-success float-right" name="submit" value="Submit">
    </form>
    <?php
    }
    ?>
    </div>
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

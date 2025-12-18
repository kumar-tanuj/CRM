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
    <title>::Members::</title>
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
                    <a href="user_tutorial_page.php" class="nav-link">
                        <i class="fa fa-info-circle"></i><span>Tutorials</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="user_project_page.php" class="nav-link">
                        <i class="fa fa-cubes fa-fw"></i><span>Projects</span>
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
                <li class="nav-item active">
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
                <div class="project--filters custom-shadow mb-3">
                        <h4 class="page--title">
                            TEAM MEMBERS
                        </h4>
                    </div>
                
                    <div class="tab-content" id="members--tabs">
                        <div class="tab-pane fade show active" id="gridv" role="tabpanel" aria-labelledby="grid">
                            <div class="row">
                                <div class="col">
                                    <?php
                                    $result = $conn->query("SELECT * FROM members");

                                    echo '<div class="cardcss">';
                                    echo '<div class="row d-flex">';


                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $name = $row["member_name"];
                                            $role = $row["role"];
                                            $email = $row["email"];
                                            $image = $row["image"];

                                            echo '<div class="col-lg-3 mb-4">';
                                            echo '<div class="card">';
                                            if (!empty($image)) {
                                                echo '<img class="card-img-top" src="' . $image . '" alt="Card image cap">';
                                            } else {
                                                echo '<img class="card-img-top" src="images/default.jpg" alt="Card image cap">';
                                            }
                                            echo '<div class="card-body font-color">';
                                            echo '<h5 class="card-title" style="font-size:22px; font-weight:500;">' . $name . '</h5>';
                                            echo '<p class="card-text mb-1 mt-2" style="font-weight:500;">' . $role . '</p>';
                                            echo '<p class="card-text" style="font-size:14px; font-weight:400;">' . $email . '</p>';
                                            echo '</div>';
                                            echo '</div>';
                                            echo '</div>';
                                        }
                                    } else {
                                        echo "0 results";
                                    }

                                    echo '</div>';
                                    echo '</div>';
                                    ?>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="listv" role="tabpanel" aria-labelledby="list">

                        <ul id="sortable">
                            <?php
                                    $result = $conn->query("SELECT * FROM members");
                                    
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-bordered">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo '<th>#</th>';
                                    echo '<th>Member Name</th>';
                                    echo '<th>Role</th>';
                                    echo '<th>Email Address</th>';
                                    echo '<th>Actions</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';

                                    if ($result->num_rows > 0) {
                                        $serialNumber = 1;
                                        while ($row = $result->fetch_assoc()) {
                                            $id = $row["id"];
                                            $name = $row["member_name"];
                                            $role = $row["role"];
                                            $email = $row["email"];
        
                                            echo '<tr>';
                                            echo '<td>' . '<b>' . $serialNumber . '</b>' . '</td>';
                                            echo '<td class="' . ($name ? '' : 'text-danger') . '">' . ($name ? $name : 'Pending') . '</td>';
                                            echo '<td class="' . ($role ? '' : 'text-danger') . '">' . ($role ? $role : 'Pending') . '</td>';
                                            echo '<td class="' . ($email ? '' : 'text-danger') . '">' . ($email ? $email : 'Pending') . '</td>';
                                            echo '<td><button type="button" class="btn btn-primary" name="viewButton">View</button></td>';
                                            echo '</tr>';
                                            $serialNumber++;
                                        }
                                    } else {
                                        echo "0 results";
                                    }

                                    echo '</tbody>';
                                    echo '</table>';
                                    ?>
                            </ul>
                        </div>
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
}
$conn->close();
?>

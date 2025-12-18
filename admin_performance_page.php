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
            width: 30%;
        }
        th:nth-child(2) {
            width: 30%;
        }
        th:nth-child(3) {
            width: 40%;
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
                        <div class="project--filters top--bar custom-shadow mb-3 mx-0">
                            <h4 class=" page--title w-100">PERFORMANCE
                                <form class="ml-auto">
                                    <div class="form-group mb-0"></div>
                                </form>
                                <ul class="nav nav-tabs ml-3" id="clientsTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="grid-view" data-toggle="tab" href="#gridv" role="tab" aria-controls="grid" aria-selected="true">
                                            <svg enable-background="new 0 0 32 32" version="1.1" viewBox="0 0 32 32">
                                                <g>
                                                    <g id="Grid" />
                                                    <g id="Meter" />
                                                    <g id="Email" />
                                                    <g id="Email_Notification" />
                                                    <g id="Inbox" />
                                                    <g id="Inbox_Notification" />
                                                    <g id="List" />
                                                    <g id="Grid_1_">
                                                        <path d="M15.1,15.1H5V7c0-1.1,0.9-2,2-2h8.1V15.1z" fill="none" stroke-miterlimit="10" />
                                                        <path d="M27,15.1H16.9V5H25c1.1,0,2,0.9,2,2V15.1z" fill="none" stroke-miterlimit="10" />
                                                        <path d="M25,27h-8.1V16.9H27V25C27,26.1,26.1,27,25,27z" fill="none" stroke-miterlimit="10" />
                                                        <path d="M15.1,27H7c-1.1,0-2-0.9-2-2v-8.1h10.1V27z" fill="none" stroke-miterlimit="10" />
                                                    </g>
                                                    <g id="Add" />
                                                    <g id="Minus" />
                                                    <g id="Basket" />
                                                </g>
                                            </svg>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="list-view" data-toggle="tab" href="#listv" role="tab" aria-controls="listv" aria-selected="false">
                                            <svg enable-background="new 0 0 64 64" version="1.1" viewBox="0 0 64 64">
                                                <g />
                                                <g id="icon">
                                                    <g>
                                                        <g>
                                                            <path d="M50.888,23.419H13.112c-2.815,0-5.106-2.168-5.106-4.832c0-2.665,2.291-4.833,5.106-4.833h37.776     c2.815,0,5.105,2.168,5.105,4.833C55.994,21.251,53.704,23.419,50.888,23.419z M13.112,15.754c-1.713,0-3.106,1.271-3.106,2.833     s1.394,2.832,3.106,2.832h37.776c1.712,0,3.105-1.271,3.105-2.832s-1.394-2.833-3.105-2.833H13.112z" />
                                                        </g>
                                                    </g>
                                                    <g>
                                                        <g>
                                                            <path d="M45.96,36.832H13.112c-2.815,0-5.106-2.168-5.106-4.832s2.291-4.832,5.106-4.832H45.96c2.815,0,5.106,2.168,5.106,4.832     S48.776,36.832,45.96,36.832z M13.112,29.168c-1.713,0-3.106,1.271-3.106,2.832s1.394,2.832,3.106,2.832H45.96     c1.713,0,3.106-1.271,3.106-2.832s-1.394-2.832-3.106-2.832H13.112z" />
                                                        </g>
                                                    </g>
                                                    <g>
                                                        <g>
                                                            <path d="M40.212,50.245H13.112c-2.815,0-5.106-2.168-5.106-4.832s2.291-4.832,5.106-4.832h27.101     c2.815,0,5.105,2.168,5.105,4.832S43.028,50.245,40.212,50.245z M13.112,42.581c-1.713,0-3.106,1.271-3.106,2.832     s1.394,2.832,3.106,2.832h27.101c1.712,0,3.105-1.271,3.105-2.832s-1.394-2.832-3.105-2.832H13.112z" />
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg>
                                        </a>
                                    </li>
                                </ul>
                            </h4>
                        </div>
                        <div class="tab-content" id="members--tabs">
                            <div class="tab-pane fade show active" id="gridv" role="tabpanel" aria-labelledby="grid">
                                <div class="row">
                                    <div class="col">
                                        <?php
                                        $sql = "SELECT * FROM members";
                                        $result = $conn->query($sql);

                                        echo '<div class="cardcss">';
                                        echo '<div class="row d-flex">';

                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $memberName = $row["member_name"];
                                                $memberRole = $row["role"];
                                                $memberEmail = $row["email"];
                                                $memberImage = $row["image"];

                                                echo '<div class="col-3 mb-4">';
                                                echo '<div class="card" data-toggle="modal">';
                                                if (!empty($memberImage)) {
                                                    echo '<img class="card-img-top" src="' . $memberImage . '" alt="Card image cap">';
                                                } else {
                                                    echo '<img class="card-img-top" src="images/default.jpg" alt="Card image cap">';
                                                }
                                                echo '<div class="card-body">';
                                                echo '<h5 class="card-title">PERFORMANCE</h5>';
                                                echo '<p class="card-text">100%</p>';
                                                echo '</div>';
                                                echo '</div>';
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<div class="col-12 text-center">';
                                            echo '<p class="text-muted h4">No Results</p>';
                                            echo '</div>';
                                        }

                                        echo '</div>';
                                        echo '</div>';
                                        ?>

                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="listv" role="tabpanel" aria-labelledby="list">

                            <form id="myForm" method="post">
                            <div class="row custom-shadow align-items-center mx-0 mb-3">
                                <div class="col-lg-3"></div>
                                <div class="col-lg-4">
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
                            
                            <div class="col-lg-4">
                                <?php
                                $selectedMonth = isset($_POST['start']) ? $_POST['start'] : date('Y-m');
                                ?>
                                <input type="month" class="form-control" id="start" name="start" value="<?php echo htmlspecialchars($selectedMonth); ?>">
                            </div>

                            <div class="col-lg-1">
                            <input type="submit" value="View" class="btn view-btn" name="submit">
                            </div>
                        </div>    
                        </form>
                                <ul id="sortable"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('myForm').addEventListener('submit', function(event) {
                event.preventDefault(); 
                
                var formData = new FormData(this);

                // Create AJAX request
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'submit.php', true);
                xhr.onload = function() {
                    if (xhr.status === 200) {
                        document.getElementById('sortable').innerHTML = xhr.responseText;
                    }
                };
                xhr.onerror = function() {
                    console.error('Request failed');
                };
                xhr.send(formData);
            });
        });
    </script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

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

            $(document).ready(function() {
                $("#date--range, #date--range2, #date--range1").daterangepicker({},
                    function(start, end, label) {
                        let startDate = start.format("DD-MM-YYYY").toString();
                        let endDate = end.format("DD-MM-YYYY").toString();

                        // document.getElementById("startDate").innerHTML =
                        //     "Start date: " + startDate;
                        // document.getElementById("endDate").innerHTML = "End date: " + endDate;

                    }
                );
            });

            $(function() {
                $("#sortable").sortable();
            });

            $(function() {
                $('#sidebarCollapse').on('click', function() {
                    $('#sidebar, #content--wrapper').toggleClass('collapsed');
                });
            });

            $(function() {
                $('.collapse--div').on('click', function() {
                    $('.projects--list').addClass('collapse--panel');
                });
            });

            $(function() {
                $('.close--tasks').on('click', function() {
                    $('.projects--list').removeClass('collapse--panel');
                });
            });

            $(function() {
                $('.start--timer').on('click', function() {
                    $(this).toggleClass('start-stop');
                });
            });

            $(function() {
                $('.add-descrp').on('click', function() {
                    $('.text--editor').toggleClass('show--editor');
                });
            });

            $(function() {
                $('.add-subtask').on('click', function() {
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

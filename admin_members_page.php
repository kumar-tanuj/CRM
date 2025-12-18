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

        <style>
            #accordion .card {
                text-align: start;
            }

            #accordion label {
                display: inline-flex;
                font-weight: 500;
                margin: 0;
                background: #28666a0f;
                padding: 0.2rem 0.5rem;
                text-transform: uppercase;
                color: #28666a;
                font-size: 14px;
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
                <li class="nav-item active">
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
                        <div class="project--filters top--bar custom-shadow">
                            <h4 class="page--title w-100">TEAM MEMBERS
                                <button type="button" class="btn btn-primary ml-2" title="Team" data-toggle="modal" data-target="#AddTeamModal"><i class="fa fa-plus"></i></button>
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

                                                echo '<div class="col-lg-3 col-sm-6 mb-4">';
                                                echo '<div class="card" data-toggle="modal">';
                                                if (!empty($memberImage)) {
                                                    echo '<img class="card-img-top" src="' . $memberImage . '" alt="Card image cap">';
                                                } else {
                                                    echo '<img class="card-img-top" src="images/default.jpg" alt="Card image cap">';
                                                }
                                                echo '<div class="card-body font-color">';
                                                echo '<h5 class="card-title" style="font-size:22px; font-weight:500;">' . $memberName . '</h5>';
                                                echo '<p class="card-text mb-1 mt-2" style="font-weight:500;">' . $memberRole . '</p>';
                                                echo '<p class="card-text" style="font-size:14px; font-weight:400;">' . $memberEmail . '</p>';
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


                                <ul id="sortable">
                                    <?php
                                    $sql = "SELECT * FROM members";
                                    $result = $conn->query($sql);

                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row["members_id"];
                                        $member_name = $row["member_name"];
                                        $role = $row["role"];
                                        $email = $row["email"];
                                    ?>
                                        <div id="accordion">
                                            <div class="card">
                                                <div class="new-card-header" id="heading_<?php echo $id; ?>">
                                                    <button class="btn btn-link font-color" data-toggle="collapse" data-target="#collapse_<?php echo $id; ?>" aria-expanded="false" aria-controls="collapse_<?php echo $id; ?>"><?php echo $member_name; ?><small class="ml-2"><?php echo $role; ?></small> <i class="fa fa-chevron-down"></i></button>
                                                </div>

                                                <div id="collapse_<?php echo $id; ?>" class="collapse" aria-labelledby="heading_<?php echo $id; ?>" data-parent="#accordion">
                                                    <div class="card-body">
                                                        <div class="container-fluid">

                                                            <div class="row mt-0 mb-2 border">
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Employee ID</label>
                                                                    <p><?php echo $row["emp_code"]; ?></p>
                                                                </div>
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Email</label>
                                                                    <p><?php echo $row["email"]; ?></p>
                                                                </div>
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Contact No.</label>
                                                                    <p><?php echo $row["contact_no"]; ?></p>
                                                                </div>
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Emergency No.</label>
                                                                    <p><?php echo $row["emc_no"]; ?></p>
                                                                </div>
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Date of Birth</label>
                                                                    <p><?php echo $row["dob"]; ?></p>
                                                                </div>
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Date of Joining</label>
                                                                    <p><?php echo $row["doj"]; ?></p>
                                                                </div>
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Aadhar</label>
                                                                    
                                                                </div>
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Salary</label>
                                                                    
                                                                </div>
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Current Address</label>
                                                                    <p><?php echo $row["current_address"]; ?></p>
                                                                </div>
                                                                <div class="col-sm-12 col-lg-3">
                                                                    <label>Permanent Address</label>
                                                                    <p><?php echo $row["permanent_address"]; ?></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    <?php
                                    }
                                    ?>
                                </ul>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

          

        <!-- ADD Modal -->
        <div class="modal fade common--modal" id="AddTeamModal" tabindex="-1" role="dialog" aria-labelledby="AddTeamModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title page--title font-color" style="font-size:28px; font-weight:600;" id="AddTeamModalLabel">ADD MEMBER</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body font-color" style="font-weight:500;">
                    <form action="admin_members_add.php" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-sm-12 col-lg-4">
                                    <div class="client--history">
                                    <img id="imagePreview" src="images/default.jpg" class="rounded" style="width: 250px; height: 250px;">
                                        <div class="d-flex justify-content-center mt-2">
                                            <label for="photo" class="btn btn-primary">
                                                Choose Photo
                                                <input type="file" class="form-control-file" id="photo" name="photo" onchange="previewImage(this);" style="display: none;">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-8">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group mb-3">
                                                <label>Member Name</label>
                                                <input type="text" class="form-control" name="name" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-3">
                                                <label>Email</label>
                                                <input type="text" class="form-control" name="email" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-3">
                                                <label>Mobile Number</label>
                                                <input type="text" class="form-control" name="phone">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-3">
                                                <label>Date of Birth</label>
                                                <input type="date" class="form-control" name="date">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-3">
                                                <label>Date of Joining</label>
                                                <input type="date" class="form-control" name="doj">
                                            </div>
                                        </div>
                             <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <label>Role</label>
                                                <select class="form-control" name="role" required>
                                                    <option value="">--Select Role--</option>
                                                    <option value="Human Resource(HR)">Human Resource(HR)</option>
                                                    <option value="Project Manager">Project Manager</option>
                                                    <option value="Online Bidder">Online Bidder</option>
                                                    <option value="Web Developer">Web Developer</option>
                                                    <option value="Graphic Designer">Graphic Designer</option>
                                                    <option value="Video Editor">Video Editor</option>
                                                    <option value="Video Editor">Graphics Designer & Video Editor</option>
                                                    <option value="PHP Developer">PHP Developer</option>
                                                    <option value="Seo Executive">Seo Executive</option>
                                                    <option value="Sales and Marketing Executive">Sales and Marketing Executive</option>
                                                    <option value="Field Sales Executive">Field Sales Executive</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                     </div>
                     <div class="col-sm-3">
                                    <div class="form-group mb-3">
                                        <label>Employee Code</label>
                                        <input type="text" class="form-control" name="emp_code" />
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group mb-3">
                                        <label>Emergency Number</label>
                                        <input type="text" class="form-control" name="emc_no" />
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group mb-3">
                                        <label>Aadhar Number</label>
                                        <input type="text" class="form-control" name="aadhar" />
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group mb-3">
                                        <label>Salary</label>
                                        <input type="text" class="form-control" name="salary" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group mb-3">
                                        <label>Current Address</label>
                                        <textarea class="form-control" rows="4" name="current_address"></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group mb-3">
                                        <label>Permanent Address</label>
                                        <textarea class="form-control" rows="4" name="permanent_address"></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="float-right mb-3 mr-3">
                                        <button type="submit" class="btn btn-modal">ADD</button>
                                    </div>
                                </div>
                            </form>
                </div>
            </div>
        </div>
    </div>
             
<script>

    function previewImage(input) {
        var file = input.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('imagePreview').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            }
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

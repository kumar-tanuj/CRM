<?php
session_start();
include 'databases/config.php';
date_default_timezone_set('Asia/Kolkata');
$current_date = date("Y-m-d");
$currentMonth = date('m');

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];
    $email = $_SESSION["user_email"];
    $pass = $_SESSION["user_password"];
    $role = $_SESSION["user_role"];

$countQuery = "SELECT COUNT(*) AS notification_count FROM projects WHERE user_id = $user_id AND DATE(date) = '$current_date'";
$result = $conn->query($countQuery);

if ($result) {
    $row = $result->fetch_assoc();
    $notificationCount = $row['notification_count'];
} else {
    $notificationCount = 0;
}

    function getGreeting()
    {
        date('H:i:s');
        $hour = date('H');
        if ($hour >= 5 && $hour < 12) {
            return "Good Morning";
        } elseif ($hour >= 12 && $hour < 17) {
            return "Good Afternoon";
        } elseif ($hour >= 17 && $hour < 20) {
            return "Good Evening";
        } else {
            return "Good Evening";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/icon" href="https://beetlemediagroup.com/wp-content/uploads/2023/07/cropped-fav-icon.png">
    <title>::DASHBOARD::</title>
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.2/min/dropzone.min.css">
<style>
.success-container {
    position: fixed;
    top: 23%;
    right: 7%;
    z-index: 1000;
    display: none;
    min-width: 280px;
    border-radius: 5px;
}
.danger-container {
    position: fixed;
    top: 23%;
    right: 7%;
    z-index: 1000;
    display: none;
    min-width: 280px;
    border-radius: 5px;
}


    .projects--grid .projects--list, .projects--grid .members--list {
    padding: 0;
}

@media (min-width: 768px) {
    .circle-tile {
        margin-bottom: 30px;
    }
}




/*.fab-container {*/
/*      position: fixed;*/
/*      bottom: 7vh;*/
/*      right: 12vh;*/
/*    }*/

/*    .fab-btn {*/
/*      background-color: #E91E63;*/
/*      color: #FFF;*/
/*      border: none;*/
/*      border-radius: 50%;*/
/*      width: 56px;*/
/*      height: 56px;*/
/*      font-size: 24px;*/
/*      cursor: pointer;*/
/*      position: relative;*/
/*      transition: background-color 0.3s;*/
/*      display: flex;*/
/*      justify-content: center;*/
/*      align-items: center;*/
/*      box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.3);*/
/*    }*/

/*    .fab-btn:hover {*/
/*      background-color: #D81B60;*/
/*    }*/

/*    .fab-options {*/
/*      list-style: none;*/
/*      padding: 0;*/
/*      margin: 0;*/
/*      position: absolute;*/
/*      bottom: 70px;*/
/*      right: 0;*/
/*      transform: translateX(50%);*/
/*      opacity: 0;*/
/*      transition: opacity 0.3s;*/
/*    }*/

/*    .fab-btn.open + .fab-options {*/
/*      opacity: 1;*/
/*    }*/

/*    .fab-option {*/
/*      margin-bottom: 10px;*/
/*      text-align: center;*/
/*    }*/

/*    .fab-option a {*/
/*      background-color: #E91E63;*/
/*      color: #FFF;*/
/*      border: none;*/
/*      border-radius: 50%;*/
/*      width: 40px;*/
/*      height: 40px;*/
/*      font-size: 18px;*/
/*      display: flex;*/
/*      justify-content: center;*/
/*      align-items: center;*/
/*      text-decoration: none;*/
/*      transition: background-color 0.3s;*/
/*    }*/

/*    .fab-option a:hover {*/
/*      background-color: #D81B60;*/
/*    }*/
    .dropzone {
      border-radius: 5px;
    }
.projects--grid .projects--list ul li {
    background: none;
}
  </style>
</head>
<body>
<div class="vertical-nav collapsed" id="sidebar">
        <div class="py-4 px-3">
            <div class="media d-flex align-items-center">
                <div class="media-body">
                    <img src="images/bmg_logo.jpg" class="logo rounded-circle" />
                </div>
            </div>
        </div>

        <ul class="nav mb-0">
            <li class="nav-item active">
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
                    <i class="fa fa-book"></i><span>Performance</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_leaves_page.php" class="nav-link">
                    <i class="fa fa-sticky-note-o fa-fw"></i><span>Leaves</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_members_page.php" class="nav-link">
                    <i class="fa fa-users"></i><span>Team Members</span>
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
        <div class="new--project--page projects--grid dashboard--page">
            <div class="projects--list">
                <div id="noty-holder"></div>
                <header id="header">
                    <nav class="navbar navbar-expand-lg navbar-dark">
                        <?php
                        $greeting = getGreeting();
                        echo "<div class='text-light h5'>{$greeting}</div>";
                        ?>
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <form class="form-inline my-2 my-lg-0 ml-auto">
                            <div class="btn-group ml-2">
                                <button type="button" class="btn btn-outline-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-bell" aria-hidden="true"></i> <span class="badge badge-danger"><?php echo $notificationCount; ?></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end px-1">
                                    <?php
                                    $notificationsQuery = "SELECT * FROM projects WHERE user_id = $user_id AND date = '$current_date'";
                                    $notificationsResult = $conn->query($notificationsQuery);

                                   if ($notificationsResult -> num_rows > 0) {
                                        echo "<li>You have new Notification</li>";
                                        while ($notification = $notificationsResult->fetch_assoc()) {
                                            echo "<li>New Project - {$notification['project_name']}</li>";
                                        }
                                    } else {
                                        echo "<li>Error fetching notifications</li>";
                                    }
                                    ?>
                                </ul>
                            </div>
                                
                                <div class="btn-group ml-2">
                                    <button type="button" class="btn btn-outline-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa fa-user" aria-hidden="true"></i> <?php echo $name; ?>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                    <li class="d-flex align-items-center justify-content-center" data-toggle="tooltip" title="Settings">
                                     <a onclick="viewModal()"><i class="fa fa-user fa-fw fa-2x text-center text-info"></i></a>
                                    </li>
                                        <li>
                                            <button type="button" class="btn btn-sm btn-view m-auto" data-toggle="modal" data-target="#modalConfirmDelete">LogOut</button>
                                        </li>
                                    </ul>
                                </div>
                            </form>
                        </div>
                    </nav>
                </header>
<div class="container-fluid mt-3 ">
  <div class="row custom-shadow align-items-center mx-0 text-center ">
    <div class="col-lg-4 col-md-4 col-sm-4 running-time">
        Timer: <span id="timer">00:00:00</span>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-4 ">
      <p id="date"></p>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-4 timerbuttons">
      <button id="start-timeBtn" class="btn start-time" data-toggle="modal" data-target="#inModal">Start</button>
      <button id="pause-timeBtn" class="btn pause-time " data-toggle="modal" data-target="#pauseModal">Pause</button>
      <button id="resume-timeBtn" class="btn resume-time" data-toggle="modal" data-target="#resumeModal">Resume</button>
      <button id="submit-timeBtn" class="btn submit-time" data-toggle="modal" data-target="#outModal">Submit</button>
    </div>
  </div>
</div>
<div class="content">
            <div class="projects-section">
                <div class="section-titles">
                    <div class="section-title">PROJECTS</div>
                </div>
              <ul class="function-list">
                    <li class="function-list__item" style="--function-color: var(--danger-color);">
                    <div class="circle-tile">
                            <a href="#">
                                <div class="circle-tile-heading dark-blue">
                                <i class="fa-solid fa-briefcase fa-3x pt-3"></i>
                                </div>
                            </a>
                            <div class="circle-tile-content dark-blue">
                                <div class="circle-tile-description text-faded">
                                    Total Projects
                                </div>
                                <div class="circle-tile-number text-faded">
                                <?php 
                                    $result = $conn->query("SELECT COUNT(*) AS project_count FROM reports WHERE MONTH(date) = $currentMonth;");
    
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        echo $row['project_count'];
                                    }
                                ?>
                                    <span id="sparklineA"></span>
                                </div>
                                <a href="#" class="circle-tile-footer"></a>
                            </div>
                        </div>
                    </li>
                    <li class="function-list__item" style="--function-color: var(--warning-color);">
                    <div class="circle-tile">
                            <a href="#">
                                <div class="circle-tile-heading green">
                                    <i class="fa-solid fa-check-double fa-4x pt-1"></i>
                                </div>
                            </a>
                            <div class="circle-tile-content green">
                                <div class="circle-tile-description text-faded">
                                    Completed Projects
                                </div>
                                <div class="circle-tile-number text-faded">
                                <?php 
                                    $result = $conn->query("SELECT COUNT(CASE WHEN project_status = 'Completed' THEN 1 ELSE NULL END) AS report_count FROM reports WHERE MONTH(date) = $currentMonth;");
    
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        echo $row['report_count'];
                                    }
                                ?>
                                </div>
                                <a href="#" class="circle-tile-footer"></a>
                            </div>
                        </div>
                    </li>
              </ul>
              <ul class="function-list">
                    <li class="function-list__item" style="--function-color: var(--primary-color);">
                    <div class="circle-tile">
                            <a href="#">
                                <div class="circle-tile-heading blue">
                                    <i class="fa fa-line-chart fa-3x"></i>
                                </div>
                            </a>
                            <div class="circle-tile-content blue">
                                <div class="circle-tile-description text-faded">
                                    Inprogress Projects
                                </div>
                                <div class="circle-tile-number text-faded">
                                <?php 
                                    $result = $conn->query("SELECT COUNT(CASE WHEN project_status = 'In Progress' THEN 1 ELSE NULL END) AS report_count FROM reports WHERE MONTH(date) = $currentMonth;");
    
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        echo $row['report_count'];
                                    }
                                ?>
                                    <span id="sparklineC"></span>
                                </div>
                                <a href="#" class="circle-tile-footer"></a>
                            </div>
                        </div>
                    </li>
                    <li class="function-list__item update-function" style="--function-color: var(--secondary-color);">
                    <div class="circle-tile">
                            <a href="#">
                                <div class="circle-tile-heading red">
                                    <i class="fa-solid fa-diagram-project fa-3x pt-3"></i>
                                </div>
                            </a>
                            <div class="circle-tile-content red">
                                <div class="circle-tile-description text-faded">
                                    Pending Projects
                                </div>
                                <div class="circle-tile-number text-faded">
                                <?php 
                                    $result = $conn->query("SELECT COUNT(CASE WHEN project_status = '' OR project_status IS NULL THEN 1 ELSE NULL END) AS report_count FROM reports WHERE MONTH(date) = $currentMonth;");
    
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        echo $row['report_count'];
                                    }
                                ?>
                                    <span id="sparklineB"></span>
                                </div>
                                <a href="#" class="circle-tile-footer"></a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="post">
              <div class="post-container">
                <div class="post-title">POST</div>
                <div class="post-content">
                    <?php
                     $result = $conn->query("SELECT post FROM status WHERE date = '$current_date'");
                     if ($result->num_rows > 0) {
                         $row = $result->fetch_assoc();
                         $content = $row["post"];
                     
                         if ($content !== null) {
                             echo '<img src="' . $content . '" class="img-fluid rounded" alt="Status Image" style="max-height: 420px;">';
                         } else {
                             echo '<img src="images/team_post.JPG" alt="post-img" class="img-fluid rounded">';
                         }
                     } else {
                         echo '<img src="images/team_post.JPG" alt="post-img" class="img-fluid rounded">';
                     }
                     ?>

                </div>
              </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="jumbotron pb-5">
                <div class="jumbotron-title">
                    <h3 class="font-weight-bold">STATUS</h3>
                    </div>
                    <hr>
                    <div class="status">
                    <?php 
                    $status_result = $conn->query("SELECT content, status_by FROM status WHERE date = '$current_date'");
                    if ($status_result->num_rows > 0) {
                        $status_row = $status_result->fetch_assoc();
                        $status = $status_row["content"];
                        $status_by = $status_row["status_by"];
                    
                        echo '<h3>' . $status . '</h3>';
                    
                        echo '<span class="text-muted" style="float: right; right: 40px; font-size: 20px;"> - by ' . $status_by . '</span>';
                    } else {
                        echo '<h3>No Status Found.</h3>';
                    }
                    ?>
                    </div>
                </div>
            </div>

            <div class="fab-container">
              <button id="fab-btn" class="fab-btn"><i class="fas fa-plus"></i></button>
                            
              <ul class="fab-options">
                <li class="fab-option">
                  <a href="#postStatusModal" data-toggle="modal" data-target="#photoModal"><i class="far fa-image"></i></a>
                </li>
                <li class="fab-option">
                  <a href="#textStatusModal" data-toggle="modal" data-target="#textModal"><i class="fas fa-font"></i></a>
                </li>
              </ul>
            </div>
  </div>
</div>
  </div>
</div>

<!-- Profile Modal -->
<div class="modal fade common--modal" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title font-color" id="profileModalLabel">Profile</h4>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Display task details here -->
                <div id="profileView"></div>
            </div>
        </div>
    </div>
</div>

<!-- Star Timer Modal -->
<div class="modal" id="inModal" tabindex="-1" role="dialog" aria-labelledby="inModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title font-color" id="inModalLabel">Clock In</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <p class="font-color font-weight-bold">Do You Want to Clock In!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-modal" data-dismiss="modal">No</button>
                <button id="showSuccessToastBtn" class="btn btn-modal" data-dismiss="modal" onclick="statTimer()">Yes</button>
            </div>
        </div>
    </div>
</div>

<!-- Pause Timer Modal -->
<div class="modal" id="pauseModal" tabindex="-1" role="dialog" aria-labelledby="pauseModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title font-color" id="pauseModalLabel">Pause Timer</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="font-color font-weight-bold">Do You Want to Pause Timer!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-modal" data-dismiss="modal">No</button>
                <button id="showDangerToastBtn" class="btn btn-modal" data-dismiss="modal" onclick="pauseTimer()">Yes</button>
            </div>
        </div>
    </div>
</div>

<!-- Resume Timer Modal -->
<div class="modal" id="resumeModal" tabindex="-1" role="dialog" aria-labelledby="resumeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title font-color" id="resumeModalLabel">Resume Timer</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <p class="font-color font-weight-bold">Do You Want to Resume Timer!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-modal" data-dismiss="modal">No</button>
                <button id="showSuccessToastBtn" class="btn btn-modal" data-dismiss="modal" onclick="resumeTimer()">Yes</button>
            </div>
        </div>
    </div>
</div>

<!-- Submit Timer Modal -->
<div class="modal" id="outModal" tabindex="-1" role="dialog" aria-labelledby="outModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title font-color" id="outModalLabel">Clock Out</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="font-color font-weight-bold">Do You Want to Clock Out!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-modal" data-dismiss="modal">No</button>
                <button id="showDangerToastBtn" class="btn btn-modal" data-dismiss="modal" onclick="stopTimer()">Yes</button>
            </div>
        </div>
    </div>
</div>
  
<!-- LogOut Modal -->
<div class="modal fade" id="modalConfirmDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-sm modal-notify modal-danger" role="document">
    <div class="modal-content text-center">
      <div class="modal-header font-color d-flex justify-content-center">
        <p class="h5">Are you sure?</p>
      </div>
      <div class="modal-body">
      <i class="fa fa-sign-out fa-3x" aria-hidden="true"></i>
      <h5 class="font-color">LogOut</h5>
      </div>
      <div class="modal-footer flex-center">
        <a href="logout.php" class="btn btn-modal">Yes</a>
        <a type="button" class="btn text-white"style="background-color:#072d5a;" data-dismiss="modal">No</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Text -->
<div class="modal fade" id="textModal" tabindex="-1" role="dialog" aria-labelledby="textModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-color" id="textModalLabel">Add Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="sendtext.php" method="post">
                <div class="textarea-container">
                    <textarea class="form-control" rows="5" name="text" placeholder="Enter Today's Status"></textarea>
                </div>
                <button type="submit" class="btn btn-modal mt-2 mr-2 float-right">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Photo -->
<div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-labelledby="photoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header ">
                <h5 class="modal-title font-color" id="photoModalLabel">Upload Post</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            <form action="sendpost.php" enctype="multipart/form-data" method="post">  
                <input name="file" type="file" class="form-control">
                <input type="submit" name="submit" value="Upload" class="btn btn-modal mr-2 mt-2 float-right">
            </form>
            </div>
        </div>
    </div>
</div>

<!-- Success Alert -->
<div class="success-container">
    <div id="successToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fa fa-check-circle text-success mr-2" aria-hidden="true"></i>
            <strong class="mr-auto">Success</strong>
            <button type="button" class="ml-2 mb-1 close" data-bs-dismiss="toast" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="toast-body">
            <div id="successMsg"></div>
        </div>
    </div>
</div>

<!-- Danger Alert -->
<div class="danger-container">
    <div id="dangerToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fa fa-exclamation-triangle text-danger mr-2" aria-hidden="true"></i>
            <strong class="mr-auto">Error</strong>
            <button type="button" class="ml-2 mb-1 close" data-bs-dismiss="toast" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="toast-body">
            <div id="errorMsg"></div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.10.2/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.2/min/dropzone.min.js"></script>

<script>
  function statTimer() {
    var inTime = new Date().toLocaleTimeString('en-US', { hour12: true });

    $.ajax({
        type: "POST",
        url: "clock_in_time.php",
        data: {inTime: inTime},
        dataType: "json",
        success: function(response){
            if(response.success){
                $('.success-container').show();
                $('#successMsg').html(response.success);
                $('#successToast').toast('show');
            } 
            else if(response.error){
                $('.danger-container').show();
                $('#errorMsg').html(response.error);
                $('#dangerToast').toast('show');
            }
        },
        error: function(xhr, status, error){
            alert("An error occurred: " + error);
        }
    });
}

function pauseTimer() {
    var breakInTime = new Date().toLocaleTimeString('en-US', { hour12: true });

    $.ajax({
        type: "POST",
        url: "break_in_time.php",
        data: {breakInTime: breakInTime},
        dataType: "json",
        success: function(response){
            if(response.success){
                $('.success-container').show(); // Corrected syntax here
                $('#successMsg').html(response.success);
                $('#successToast').toast('show');
            } else if(response.error){
                $('.danger-container').show();
                $('#errorMsg').html(response.error);
                $('#dangerToast').toast('show');
            }
        },
        error: function(xhr, status, error){
            alert("An error occurred: " + error);
        }
    });
}

function resumeTimer() {
    var breakOutTime = new Date().toLocaleTimeString('en-US', { hour12: true });

    $.ajax({
        type: "POST",
        url: "break_out_time.php",
        data: {breakOutTime: breakOutTime},
        dataType: "json",
        success: function(response){
            if(response.success){
                $('.success-container').show(); // Corrected syntax here
                $('#successMsg').html(response.success);
                $('#successToast').toast('show');
            } else if(response.error){
                $('.danger-container').show();
                $('#errorMsg').html(response.error);
                $('#dangerToast').toast('show');
            }
        },
        error: function(xhr, status, error){
            alert("An error occurred: " + error);
        }
    });
}

function stopTimer() {
    var outTime = new Date().toLocaleTimeString('en-US', { hour12: true });

    $.ajax({
        type: "POST",
        url: "clock_out_time.php",
        data: {outTime: outTime},
        dataType: "json",
        success: function(response){
            if(response.success){
                $('.success-container').show(); // Corrected syntax here
                $('#successMsg').html(response.success);
                $('#successToast').toast('show');
            } else if(response.error){
                $('.danger-container').show();
                $('#errorMsg').html(response.error);
                $('#dangerToast').toast('show');
            }
        },
        error: function(xhr, status, error){
            alert("An error occurred: " + error);
        }
    });
}

$(document).ready(function() {
            loadTimer();
        });

        function loadTimer() {
            $.ajax({
                url: 'timer.php',
                type: 'GET',
                success: function(response) {
                    $('#timer').html(response);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }

        setInterval(function() {
            loadTimer();
        }, 1000);

  window.addEventListener('scroll', function() {
    var buttons = document.querySelectorAll('.button');
    var scrollPosition = window.scrollY;

    buttons.forEach(function(button) {
      if (scrollPosition > 100) { 
        button.classList.add('turned'); 
      } else {
        button.classList.remove('turned'); 
      }
    });
  });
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
function viewModal() {
    $.ajax({
        type: "POST",
        url: "admin_profile_update.php",
        
        success: function(response) {
            document.getElementById('profileView').innerHTML = response;
            $('#profileModal').modal('show');
        },
        error: function(xhr, status, error) {
            console.log("Error fetching report details: " + error);
        }
    });
}


function updateDate() {
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('date').textContent = now.toLocaleDateString('en-US', options);
  }

  updateDate();
  
  document.addEventListener('DOMContentLoaded', function() {
    var fabBtn = document.getElementById('fab-btn');
    fabBtn.addEventListener('click', function() {
      this.classList.toggle('open');
    });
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

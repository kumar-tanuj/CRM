<?php
session_start();
include 'databases/config.php';
if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];
    $email = $_SESSION["user_email"];
    $pass = $_SESSION["user_password"];
    $image = $_SESSION["user_image"];
    $role = $_SESSION["user_role"];

    date_default_timezone_set('Asia/Kolkata');
    $current_date = date("Y-m-d");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>::Project::</title>
    <link rel="stylesheet" href="css/font-awesome.css" />
    <link rel="stylesheet" href="css/bootstrap-reboot.min.css" />
    <link rel="stylesheet" href="css/bootstrap-grid.min.css" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/jquery-ui.css">
    <!-- <link rel="stylesheet" href="/resources/demos/style.css"> -->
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
            <li class="nav-item active">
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
                    <i class="fa fa-book"></i><span>Performance</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user_leaves_page.php" class="nav-link">
                    <i class="fa fa-sticky-note-o fa-fw"></i><span>Leaves</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user_members_page.php" class="nav-link">
                    <i class="fa fa-users"></i><span>Team Members</span>
                </a>
            </li>
        </ul>
        <div class="nav-item">
            <a href="user_settings_page.php" class="nav-link">
                <i class="fa fa-cog fa-fw"></i><span>Settings</span>
            </a>
        </div>
    </div>
    <!-- Add Project Modal -->
    <div id="content--wrapper" class="collapsed">
        <div class="page--content">
            <div class="projects--grid new--project--page">

                <div class="projects--list">
                    
                <div class="project--filters mb-3 custom-shadow mx-0">
            <h4 class="page--title">
                PROJECTS
            </h4>
        </div>

            <div class="project-table">
                <?php
          $result = $conn->query("SELECT * FROM projects WHERE project_name = 'Additional Project' AND assigned_to = '$name'");
            if ($result->num_rows > 0) {
            echo '<div class="custom-shadow">';
              echo '<table class="table">
                <thead>
                  <tr>
                    <th>S.No.</th>
                    <th>Project Name</th>
                    <th>Client Name</th>
                    <th>Assigned Members</th>
                    <th>Estimated Time</th>
                    <th>Priority</th>
                    <th>Tasks</th>
                    <th>Status</th>
                  </tr>
                </thead>
              <tbody>';
        $serialNumber = 1;
          while ($row = $result->fetch_assoc()) {
            $add_project = $row['project_name'];
            $client = $row['client_name'];
            $priority = $row['priority'];
            $est_time = $row['est_time'];

          echo '<tr>
            <td>' . $serialNumber . '</td>
            <td>' . $add_project . '</td>
            <td>' . $client . '</td>
            <td>' . $name . '</td>
            <td>' . $est_time . '</td>';

            if ($priority == "High") {
                echo '<td>High</td>';
            } elseif ($priority == 'Medium') {
                echo '<td>Medium</td>';
            } else {
                echo '<td>Low</td>';
            }
            
          echo '<td>
                  <button class="btn btn-view w-100" data-toggle="modal" data-target="#userTaskModal" onclick="userTaskDetail(' . $row['project_id'] . ')">View</button>
                </td>';
          echo '<td>
          <button class="btn btn-accept w-100" data-toggle="modal" data-target="#userAcceptModal">
    Accept
</button>
      </td>';

           $result = $conn->query("SELECT * FROM projects WHERE assigned_to = '$name' AND date = '$current_date'");

                if ($result->num_rows > 0) {
                    $serialNumber++;
                    while ($row = $result->fetch_assoc()) {
                        $projectName = $row["project_name"];
                        $clientContract = $row["client_name"];
                        $memberName = $row["assigned_to"];
                        $estTime = $row["est_time"];
                        $priority = $row["priority"];
                        echo '<tr>
                 <td><b>' . $serialNumber . '</b></td>
                 <td>' .  $projectName . '</td>
                 <td>' .  $clientContract . '</td>
                 <td>' . $memberName . '</td>
             <td>' .  $estTime . '</td>';
                             if ($priority == "High") {
                                echo '<td>High</td>';
                            } elseif ($priority == 'Medium') {
                                echo '<td>Medium</td>';
                            } else {
                                echo '<td>Low</td>';
                            }
                            echo '<td><button class="btn btn-view w-100" data-toggle="modal" data-target="#userTaskModalView" onclick="userTaskView(' . $row['project_id'] . ')">View</button>
                 </td>';
                            echo '<td><button type="button" class="btn btn-accept w-100" data-toggle="modal" data-target="#AddTaskModal">Accept</button></td>
                </tr>'; 
                            $serialNumber++;
                        }
          }
            echo '</tbody>';
            echo '</table>';
            echo '</div>';
            }
        }
        
        ?>
             
             </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Task Accept Modal -->
    <div class="modal fade common--modal" id="userAcceptModal" tabindex="-1" role="dialog" aria-labelledby="userAcceptModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header  font-color">
                    <h4 class="modal-title" id="userAcceptModalLabel">Create New Task</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body font-color">
                    <form action="user_task_add.php" method="post">
                        <div class="form-group">
                            <label for="project_name" class="font-weight-normal">Project Name:</label>
                            <?php
                            $defaultNewResult = $conn->query("SELECT project_name FROM projects WHERE project_id = 1");
                            if ($defaultNewResult->num_rows > 0) {
                                echo '<select class="form-control" name="project_name">';
                                echo "<option value=''>--Select Project--</option>";
                                while ($row = $defaultNewResult->fetch_assoc()) {
                                    $defaultProjectName = $row['project_name'];
                                    echo "<option value='$defaultProjectName'>$defaultProjectName</option>";
                                }
                                echo '</select>';
                            }
                            ?>
                        </div>
                        <div class="form-group">
                            <label for="taskName" class="form-label font-weight-normal">Task Name</label>
                            <input type="text" class="form-control" id="taskName" name="task_name" placeholder="Give Name to Task" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-normal">Estimated Time:</label>
                            <div class="form-row">
                                <div class="col">
                                    <select name="hours" class="form-control mb-2">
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
                                <div class="col">
                                    <select name="minutes" class="form-control mb-2">
                                        <option value=''>--Select Minutes--</option>
                                        <?php
                                        for ($i = 0; $i <= 55; $i += 5) {
                                            echo "<option value=\"$i minutes\">$i Minutes</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="undrstd_req" class="font-weight-normal">Did you understand the Requirements?</label>
                            <select name="undrstd_req" class="form-control mb-2">
                                <option value="">--Select--</option>
                                <option value="Yes">Yes I Understood</option>
                                <option value="No">No I don't Understood</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-modal float-right">Add Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
    <!-- Admin Task Accept Modal -->
    <div class="modal fade common--modal" id="AddTaskModal" tabindex="-1" role="dialog" aria-labelledby="AddTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header font-color">
                    <h4 class="modal-title" id="AddTaskModalLabel">Create New Task</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body font-color">
                    <form action="user_newTask_add.php" method="post">
                        <div class="form-group">
                            <label for="project_name" class="font-weight-normal">Project Name:</label>
                            <?php
                            $defaultNewResult = $conn->query("SELECT project_name FROM projects WHERE assigned_to = '$name' AND date = '$current_date'");
                            if ($defaultNewResult->num_rows > 0) {
                                echo '<select class="form-control" name="project_name">';
                                echo "<option value=''>--Select Project--</option>";
                                while ($row = $defaultNewResult->fetch_assoc()) {
                                    $defaultnewProjectName = $row['project_name'];
                                    echo "<option value='$defaultnewProjectName'>$defaultnewProjectName</option>";
                                }
                                echo '</select>';
                            }
                            ?>
                        </div>
                        <div class="form-group">
                            <label for="taskName" class="form-label font-weight-normal">Task Name</label>
                            <input type="text" class="form-control" id="taskName" name="task_name" placeholder="Give Name to Task" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-normal">Estimated Time:</label>
                            <div class="form-row">
                                <div class="col">
                                    <select name="hours" class="form-control mb-2">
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
                                <div class="col">
                                    <select name="minutes" class="form-control mb-2">
                                        <option value=''>--Select Minutes--</option>
                                        <?php
                                        for ($i = 0; $i <= 55; $i += 5) {
                                            echo "<option value=\"$i minutes\">$i Minutes</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="undrstd_req" class="font-weight-normal">Did you understand the Requirements?</label>
                            <select name="undrstd_req" class="form-control mb-2">
                                <option value="">--Select--</option>
                                <option value="Yes">Yes I Understood</option>
                                <option value="No">No I don't Understood</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-modal float-right">Add Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<!-- Task View Modal -->
<div class="modal fade common--modal" id="userTaskModalView" tabindex="-1" role="dialog" aria-labelledby="userTaskModalViewLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header font-color">
                <h4 class="modal-title" id="userTaskModalViewLabel">Tasks</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body font-color">
                <!-- Display task details here -->
                <div id="userTaskViewDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade common--modal" id="userTaskModal" tabindex="-1" role="dialog" aria-labelledby="userTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header font-color">
                <h4 class="modal-title" id="userTaskModalLabel">Tasks</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body font-color">
                <!-- Display task details here -->
                <div id="userTaskDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
    <script>

        var currentUrl = window.location.href;

var navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(function(link) {
    if (link.href === currentUrl) {
        link.classList.add('active');
    }
});
        function userTaskDetail(taskId) {
            $.ajax({
                type: "POST",
                url: "user_tasks.php",
                data: {
                    taskId: taskId
                },
                success: function(response) {
                    document.getElementById('userTaskDetails').innerHTML = response;
                    $('#userTaskModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.log("Error fetching task details: " + error);
                }
            });
        }

        function userTaskView(taskId) {
            $.ajax({
                type: "POST",
                url: "user_tasks_view.php",
                data: {
                    taskId: taskId
                },
                success: function(response) {
                    document.getElementById('userTaskViewDetails').innerHTML = response;
                    $('#userTaskModalView').modal('show');
                },
                error: function(xhr, status, error) {
                    console.log("Error fetching task details: " + error);
                }
            });
        }

      </script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="js/select-js.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script>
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
    echo header('location: index.php');
}

$conn->close();
?>

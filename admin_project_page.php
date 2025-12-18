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
                <a href="admin_dashboard.php" class="nav-link">
                    <i class="fa-solid fa-house"></i><span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_tutorial_page.php" class="nav-link">
                    <i class="fa fa-info-circle"></i><span>Tutorials</span>
                </a>
            </li>
            <li class="nav-item active">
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
    <!-- Add Project Modal -->
    <div id="content--wrapper" class="collapsed">
        <div class="page--content">
            <div class="projects--grid new--project--page">

                <div class="projects--list">
                    
                <div class="project--filters custom-shadow mb-3">
            <h4 class=" page--title">
                ADD PROJECTS
            </h4>
        </div>
                <div class="main_body ">
                                        <form id="myForm" action="admin_project_add.php" method="post" novalidate>
                        <div class="step active" id="step1">

                            <div class="row add-project-row custom-shadow">

                                <div class="col-lg-2 col-md-3 project-label pt-2">
                                    <label for="field1" >Project Name : </label>
                                </div>

                                <div class="col-lg-8 col-md-5 project-input">
                                    <input type="text" id="field1" name="field1" class="form-control" placeholder="--Type Project Name to 'Edit' or Enter New Project Name to 'Add'--" required>
                                </div>

                                <div class="col-lg-2 col-md-4 project-buttons">
                                    <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next" style="float: right; ">Next</button>
                                </div>

                            </div>

                        </div>

                        <div class="step" id="step2">
                        <div class="row add-project-row custom-shadow">

                                <div class="col-lg-2 col-md-3 project-label pt-2">
                                    <label for="field2">Client/Contract : </label>
                                </div>

                                <div class="col-lg-8 col-md-4 project-input">
                                    <input type="text" id="field2" name="field2" class="form-control" placeholder="--Client/Contract--" required>
                                </div>

                                <div class="col-lg-2 col-md-5 project-buttons ">
                                        <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous">Previous</button>
                                        <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next ms-2" style="float: right; ">Next</button>
                                </div>
                        </div>
                            </div>
                            

                        <div class="step" id="step3">
                            <div class="row add-project-row custom-shadow">

                                <div class="col-lg-2 col-md-3 project-label pt-2">
                                    <label for="field3">Assigned To: </label>
                                </div>

                                <div class="col-lg-8 col-md-4 project-input">
                                        <?php
                                    $sql = "SELECT member_name FROM members";
                                    $result = $conn->query($sql);
                                    if ($result->num_rows > 0) {
                                        echo '<select name="emp_name[]" class="form-control " multiple>';
                                        while ($row = $result->fetch_assoc()) {
                                            echo '<option>' . $row["member_name"] . '</option>';
                                        }
                                        echo '</select>';
                                    }
                                    ?>
                                </div>

                                <div class="col-lg-2 col-md-5 project-buttons">
                                    <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous" >Previous</button>
                                    <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next " style="float: right;">Next</button>
                                </div>
                                </div>
                        </div>


                        <div class="step" id="step4">
                            <div class="row add-project-row custom-shadow">

                            <div class="col-lg-2 col-md-3 project-label pt-2">
                                <label>Estimated Time:</label>
                            </div>

                            <div class="col-lg-4 col-md-2 project-input">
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

                            <div class="col-lg-4 col-md-2 project-input">
                                <select name="minutes" class="form-control mb-2">
                                    <option value=''>--Select Minutes--</option>
                                        <?php
                                        for ($i = 0; $i <= 55; $i += 5) {
                                            echo "<option value=\"$i\">$i Minutes</option>";
                                        }
                                        ?>
                                    </select>
                            </div>

                            <div class="col-lg-2 col-md-5 project-buttons ">
                                <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous" >Previous</button>
                                <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next" style="float: right; ">Next</button>
                            </div>
                                    </div>
                        </div>

                        <div class="step" id="step5">
                            <div class="row add-project-row custom-shadow">
                                <div class="col-lg-2 col-md-3 project-label pt-2">
                                    <label for="field5">Priority: </label>
                                </div>

                                <div class="col-lg-8 col-md-4 project-input">
                                    <select name="field5" class="form-control">
                                    <option value="">--Select--</option>
                                    <option value="Low">Low</option>
                                    <option value="Medium">Medium</option>
                                    <option value="High">High</option>
                                    </select>
                                </div>

                                <div class="col-lg-2 col-md-5 project-buttons">
                                    <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous " >Previous</button>
                                    <button type="button" id="submitBtn" onclick="submitForm()" class="btn btn-submitBtn" style="float: right;">Submit</button>
                                </div>
                                
                                    </div>
                        </form>
                </div>

                <div class="project-table custom-shadow">
                    <div class="row my-2">
                        <div class="col-12">
                            <h4 class="" style="color:#072d5a;">PROJECTS</h4>
                        </div>
                    </div>
                    
                <?php
          $result = $conn->query("SELECT * FROM projects WHERE project_name = 'Additional Project'");
            if ($result->num_rows > 0) {
              echo '<table class="table mb-0">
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
                    <th>Action</th>
                  </tr>
                </thead>
              <tbody>';
        $serialNumber = 1;
          while ($row = $result->fetch_assoc()) {
            $add_project = $row['project_name'];
            $client = $row['client_name'];
            $priority = $row['priority'];
            $est_time = $row['est_time'];
            $assignedTo = $row["assigned_to"];
            $assignedBy = $row["assigned_by"];
          
            echo '<tr>
            <td>' . $serialNumber . '</td>
            <td>' . $add_project . '</td>
            <td>' . $client . '</td>
            <td>' . $assignedTo . '</td>
            <td>' . $est_time . '</td>';
        

            if ($priority == "High") {
                echo '<td>High</td>';
            } elseif ($priority == 'Medium') {
                echo '<td>Medium</td>';
            } else {
                echo '<td>Low</td>';
            }
            
          echo '<td>
                  <button class="btn btn-view" data-toggle="modal" data-target="#userTaskModal" onclick="userTaskDetail(' . $row['project_id'] . ')">View</button>
                </td>';
          if ($assignedTo == $name) {
          echo '<td><button class="btn btn-accept" data-toggle="modal" data-target="#adminAcceptModal">Accept</button></td>';
          } else {
            echo '<td><button type="button" class="btn btn-accept" data-toggle="modal" data-target="#disableModal">Accept</button></td>';
          }
          echo '<td><button class="btn btn-icon" data-toggle="modal" data-target="#adminEditModal"><i class="fa fa-pencil"></i></button>
                  <button class="btn btn-icon" data-toggle="modal" data-target="#adminDeleteModal"><i class="fa fa-trash-o"></i></button>
                </td>
            </tr>';
            $serialNumber++;
        }
           $result = $conn->query("SELECT * FROM projects WHERE date = '$current_date'");

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $projectId = $row["project_id"];
                                            $projectName = $row["project_name"];
                                            $clientContract = $row["client_name"];
                                            $memberName = $row["assigned_to"];
                                            $estTime = $row["est_time"];
                                            $priority = $row["priority"];
                                            $userIdResult = $conn->prepare("SELECT id FROM users WHERE name = ?");
                                            $userIdResult->bind_param("s", $memberName);
                                            $userIdResult->execute();
                                            $userIdResult->bind_result($userId);
                                            $userIdResult->fetch();
                                            $userIdResult->close();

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
                                            if ($memberName == $name) {
                                            echo '<td><button class="btn btn-view " data-toggle="modal" data-target="#adminTaskModal" onclick="adminTaskDetail(' . $row["project_id"] . ')">View</button></td>';
                                            } else {
                                                echo '<td><button class="btn btn-view " data-toggle="modal" data-target="#adminTaskViewModal" onclick="adminTaskView(' . $row["project_id"] . ')">View</button></td>';
                                            }
                                            if ($memberName == $name) {
                                                echo '<td><button type="button" class="btn btn-accept " data-toggle="modal" data-target="#userAcceptModal">Accept</button></td>';
                                            } else {
                                                echo '<td><button type="button" class="btn btn-accept " data-toggle="modal" data-target="#disableModal">Accept</button></td>';
                                            }
                                            echo '<td>
                                                     <button type="button" class="btn btn-icon" onclick="adminProjectEdit(' . $row["project_id"] . ')" ><i class="fa fa-pencil"></i></button>
                                                     <button type="button" class="btn btn-icon" onclick="deleteProject(' . $row["project_id"] . ')" ><i class="fa fa-trash-o"></i></button>                                   
                                                  </td>
                             </tr>';
                                            $serialNumber++;
                                        }
          }
            echo '</tbody>';
            echo '</table>';
            }
        
        
        ?>
             
             </div>
                </div>
            </div>
        </div>
    </div>

    <!--Status Modal -->
    <div class="modal fade common--modal" id="disableModal" tabindex="-1" role="dialog" aria-labelledby="disableModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header font-color">
                    <h4 class="modal-title" id="disableModalLabel">TASKS</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body font-color">
                    <p>This Project Can't be Accepted by You.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modal" data-dismiss="modal">Okay</button>
                </div>
            </div>
        </div>
    </div>

    <!--Status Modal -->
    <div class="modal fade common--modal" id="userAcceptModal" tabindex="-1" role="dialog" aria-labelledby="userAcceptModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header font-color">
                    <h4 class="modal-title" id="userAcceptModalLabel">TASKS</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body font-color">
                <form action="admin_task_add.php" method="post">
                        <div class="form-group">
                            <label for="project_name" class="font-weight-normal">Project Name:</label>
                            <?php
                            $defaultResult = $conn->query("SELECT project_name FROM projects WHERE assigned_to = '$name' AND date = '$current_date'");
                            if ($defaultResult->num_rows > 0) {
                                echo '<select class="form-control" name="project_name">';
                                echo "<option value=''>--Select Project--</option>";
                                while ($row = $defaultResult->fetch_assoc()) {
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
                                            echo "<option value=\"$i\">$i Minutes</option>";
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
    <div class="modal fade common--modal" id="adminAcceptModal" tabindex="-1" role="dialog" aria-labelledby="adminAcceptModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header font-color">
                    <h4 class="modal-title" id="adminAcceptModalLabel">Create New Task</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body font-color">
                    <form action="admin_task_add.php" method="post">
                        <div class="form-group">
                            <label for="project_name" class="font-weight-normal">Project Name:</label>
                            <?php
                            $defaultResult = $conn->query("SELECT project_name FROM projects WHERE project_id = 1");
                            if ($defaultResult->num_rows > 0) {
                                echo '<select class="form-control" name="project_name">';
                                echo "<option value=''>--Select Project--</option>";
                                while ($row = $defaultResult->fetch_assoc()) {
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
                                            echo "<option value=\"$i\">$i Minutes</option>";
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
<div class="modal fade common--modal" id="adminTaskModal" tabindex="-1" role="dialog" aria-labelledby="adminTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header font-color">
                <h4 class="modal-title" id="adminTaskModalLabel">Tasks</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body font-color">
                <!-- Display task details here -->
                <div id="adminTaskDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade common--modal" id="adminTaskViewModal" tabindex="-1" role="dialog" aria-labelledby="adminTaskViewModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header font-color">
                <h4 class="modal-title" id="adminTaskViewModalLabel">Tasks</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body font-color">
                <!-- Display task details here -->
                <div id="adminTaskViews"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade common--modal" id="adminProjectEditModal" tabindex="-1" role="dialog" aria-labelledby="adminProjectEditModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header font-color">
                <h4 class="modal-title" id="adminProjectEditModalLabel">Update Project</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body font-color">
                <!-- Display task details here -->
                <div id="adminProjectUpdates"></div>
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

<!--Admin Edit Modal -->
<div class="modal fade common--modal" id="adminEditModal" tabindex="-1" role="dialog" aria-labelledby="adminEditModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header font-color">
                <h4 class="modal-title" id="adminEditModalLabel">Edit</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body font-color">
                <p>Unable to Edit This Project.</p>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-modal" data-dismiss="modal">Okay</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Project Modal -->
<div class="modal fade common--modal" id="adminDeleteModal" tabindex="-1" role="dialog" aria-labelledby="adminDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header font-color">
                <h4 class="modal-title" id="adminDeleteModalLabel">Delete</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body font-color">
                <p class="font-color">Unable to Delete This Project.</p>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-modal" data-dismiss="modal">Okay</button>
            </div>
        </div>
    </div>
</div>
    <script>
        let currentStep = 1;
        function nextStep() {
            if (currentStep < 5) {
                document.getElementById(`step${currentStep}`).classList.remove('active');
                currentStep++;
                document.getElementById(`step${currentStep}`).classList.add('active');
            }
            if (currentStep > 4) {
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
        function userTaskDetail(taskId) {
            $.ajax({
                type: "POST",
                url: "admin_tasks.php",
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

        function adminTaskView(viewId) {
            $.ajax({
                type: "POST",
                url: "admin_tasks_user_view.php",
                data: {
                    viewId: viewId
                },
                success: function(response) {
                    document.getElementById('adminTaskViews').innerHTML = response;
                    $('#adminTaskViewModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.log("Error fetching task details: " + error);
                }
            });
        }

        function adminTaskDetail(projectId) {
            $.ajax({
                type: "POST",
                url: "admin_tasks_view.php",
                data: {
                    projectId: projectId
                },
                success: function(response) {
                    document.getElementById('adminTaskDetails').innerHTML = response;
                    $('#adminTaskModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.log("Error fetching task details: " + error);
                }
            });
        }

        function adminProjectEdit(projectId) {
            $.ajax({
                type: "POST",
                url: "admin_project_update.php",
                data: {
                    projectId: projectId
                },
                success: function(response) {
                    document.getElementById('adminProjectUpdates').innerHTML = response;
                    $('#adminProjectEditModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.log("Error fetching task details: " + error);
                }
            });
        }

function deleteProject(projectId) {
    if (confirm("Are you sure you want to delete this project?")) {
        $.ajax({
            type: "POST",
            url: "admin_delete_project.php",
            data: {
                projectId: projectId
            },
            success: function(response) {
                alert("Project deleted successfully");
                location.reload();
            },
            error: function(xhr, status, error) {
                alert("Error deleting project: " + error);
            }
        });
    }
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
    header('location: index.php');
    exit();
}

$conn->close();
?>

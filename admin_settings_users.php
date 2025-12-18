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
        <title>::Settings::</title>
        <link rel="stylesheet" href="css/font-awesome.css" />
        <link rel="stylesheet" href="css/lightbox.css" />
        <link rel="stylesheet" href="css/daterangepicker.css" />
        <link rel="stylesheet" href="css/bootstrap-reboot.min.css" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link rel="shortcut icon" type="image/icon" href="https://beetlemediagroup.com/wp-content/uploads/2023/07/cropped-fav-icon.png">
        <link rel="stylesheet" href="css/bootstrap-grid.min.css" />
        <link rel="stylesheet" href="css/bootstrap.min.css" />
        <link rel="stylesheet" href="css/custom.css" />
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
        <style>
    #userModal .modal-dialog {
    max-width: 780px;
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
                        <i class="fa fa-th-large fa-fw"></i><span>Dashboard</span>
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
            <div class="nav-item active">
                <a href="admin_settings_page.php" class="nav-link">
                    <i class="fa fa-cog fa-fw"></i><span>Settings</span>
                </a>
            </div>
        </div>

        <div id="content--wrapper" class="collapsed">
            <div class="page--content">
                <div class="new--project--page projects--grid setting--page">
                    <div class="projects--list">
                        <div class="project--filters top--bar">
                        <h3 aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                  <li class="breadcrumb-item"><a href="admin_settings_page.php">SETTINGS</a></li>
                                  <li class="breadcrumb-item active" aria-current="page">USERS</li>
                                </ol>
                            </h3>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-sm-12">
                                                <?php

                                                $result = $conn->query("SELECT * FROM members");
                                                if ($result->num_rows > 0) {
                                                    echo '
                                                    <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>S. No.</th>
                                                        <th>Member Name</th>
                                                        <th>Role</th>
                                                        <th>Email Address</th>
                                                        <th>Phone Number</th>
                                                        <th class="pl-4">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>';
                                                    $serialNumber = 1;

                                                    while ($row = $result->fetch_assoc()) {
                                                        $id = $row["members_id"];
                                                        $user_name = $row["member_name"];
                                                        $member_role = $row["role"];
                                                        $member_email = $row["email"];
                                                        $mob = $row["contact_no"];

                                                        echo '<tr>
                                                    <td>' . $serialNumber . '</td>
                                                    <td>' . $user_name . '</td>
                                                    <td>' . $member_role . '</td>
                                                    <td>' . $member_email . '</td>
                                                    <td>' . $mob . '</td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-edit" onclick="openModal(' . $row['members_id'] . ')"><i class="fa fa-pencil"></i></button>
                                                        <button type="button" class="btn btn-del m-auto" onclick="deleteUser(' .$row['members_id']. ')"><i class="fa fa-trash-o"></i></button>
                                                    </td>
                                                </tr>';
                                                        $serialNumber++;
                                                    }
                                                } else {
                                                    echo '<div class="col-12 text-center">';
                                                    echo '<p class="text-muted h4">No Results</p>';
                                                    echo '</div>';
                                                }

                                                echo '</tbody>
                                                </table>';

                                                ?>
                                            
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>


<!-- Update Modal -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
      <div class="modal-body">
        <!-- Display user details here -->
        <div id="userDetails"></div>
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
            function openModal(userId) {
    document.getElementById('userDetails').innerHTML = '<div>Loading...</div>';

    $.ajax({
        type: "POST",
        url: "admin_update_user.php",
        data: { userId: userId },
        success: function(response) {
            document.getElementById('userDetails').innerHTML = response;
            $('#userModal').modal('show');
        },
        error: function(xhr, status, error) {
            console.log("Error fetching user details: " + error);
            document.getElementById('userDetails').innerHTML = '<div>Error fetching user details</div>';
        }
    });
}

function deleteUser(userId) {
    if (confirm("Are you sure you want to delete this Member?")) {
        $.ajax({
            type: "POST",
            url: "admin_delete_user.php",
            data: {
                userId: userId
            },
            success: function(response) {
                alert("Member deleted successfully");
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
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    </body>

    </html>
<?php
} else {
    header('location: index.php');
}
$conn->close();
?>

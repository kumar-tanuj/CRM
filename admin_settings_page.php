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

    $sql = "SELECT * FROM members WHERE member_name = '$name'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $member_name = $row['member_name'];
        $member_email = $row['email'];
        $phone = $row['contact_no'];
        $dateOfBirth = $row['dob'];
        $dateOfJoining = $row['doj'];
        $member_role = $row['role'];
        $empCode = $row['emp_code'];
        $emcNo = $row['emc_no'];
        $aadhar = $row['aadhar'];
        $salary = $row['salary'];
        $currentAddress = $row['current_address'];
        $permanentAddress = $row['permanent_address'];
        $member_image = $row['image'];

        date_default_timezone_set('Asia/Kolkata');
        $current_date = date("Y-m-d");
    }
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
        <link rel="stylesheet" href="css/bootstrap-grid.min.css" />
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
        <link rel="stylesheet" href="css/custom.css" />
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
    body {
        background-color: #fff;
    }
    .Polaris-Box {
      padding: 1rem;
    }
    
    .Polaris-Text--headingSm {
      font-size: 1.5rem;
      margin-bottom: 1rem;
    }

    .Polaris-OptionList-Option__SingleSelectOption {
      padding: 0.5rem;
      margin-bottom: 0.5rem;
      width: 100%;
      text-align: left;
      border: 1px solid #dee2e6;
      border-radius: 0.25rem;
      cursor: pointer;
      background-color: #fff;
    }

    .Polaris-OptionList-Option__SingleSelectOption:hover {
      background-color: #f8f9fa;
    }

    .container-fluid {
      padding: 0;
    }

    .card {
      border: none;
    }

    .card-body {
      padding: 0.5rem;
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
                    <a href="admin_attendance_page.php" class="nav-link">
                        <i class="fa fa-clock-o fa-fw"></i><span>Attendance</span>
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
<h3 class="custom-shadow font-color mx-0 m-3" style="font-size:28px; font-weight:600;">SETTINGS</h3>     
<div class="container p-4 setting-card-shadow" style="width:860px;">
            <div class="row">
      <div class="col-lg-4 border-right">
        <div class="card mb-4">
          <div class="card-body text-center mt-3">
            <?php
            if (!empty($member_image)) {
              echo '<img id="imagePreview" src="'.$member_image.'" alt="avatar"
              class="rounded-circle img-fluid" style="width: 145px; height: 145px;">';
            } else {
            echo '<img src="images/default.jpg" alt="avatar"
              class="rounded-circle img-fluid" style="width: 145px; height: 145px;">';
            }
            ?>
            <h4 class="my-3 font-color font-weight-bold"><?php echo $member_name; ?></h4>
            <h6 class="font-color font-weight-bold mb-1"><?php echo $member_role; ?></h6>
            <p class="font-color font-weight-normal mb-3">Beetle Media Group</p>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-body font-color" style="font-weight:400;">
            <div class="row mt-3 ml-2">
              <div class="col-sm-3">
                <p class="mb-0">Full Name</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $member_name; ?></p>
              </div>
            </div>
            <hr>
            <div class="row ml-2">
              <div class="col-sm-3">
                <p class="mb-0">Email</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $member_email; ?></p>
              </div>
            </div>
            <hr>
            <div class="row ml-2">
              <div class="col-sm-3">
                <p class="mb-0">Date of Birth</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $dateOfBirth; ?></p>
              </div>
            </div>
            <hr>
            <div class="row ml-2">
              <div class="col-sm-3">
                <p class="mb-0">Mobile</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $phone; ?></p>
              </div>
            </div>
            <hr>
            <div class="row ml-2">
              <div class="col-sm-3">
                <p class="mb-0">Address</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $permanentAddress; ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <ul class="list-unstyled text-center">
              <a href="admin_settings_users.php"><li class="btn btn-view" style="max-width:98px;">
                  CRM Users
                </li></a>
              <a href="#" data-toggle="modal" data-target="#modalConfirmDelete"><li class="btn btn-view" style="max-width:80px;" >
                    LogOut
                </li></a>
            </ul>
            </div>



            </div>

       
<!--Modal: modalConfirmDelete-->
<div class="modal fade" id="modalConfirmDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-sm modal-notify modal-danger" role="document">
    <div class="modal-content text-center">
      <div class="modal-header d-flex justify-content-center">
        <p class="font-color" style="font-size:28px; font-weight:600;">Are you sure?</p>
      </div>
      <div class="modal-body">
      <i class="fa fa-sign-out fa-3x" aria-hidden="true"></i>
      <h5 class="font-color" style="font-weight:500;">LogOut</h5>
      </div>
      <div class="modal-footer flex-center">
        <a href="logout.php" class="btn btn-modal">Yes</a>
        <a type="button"  class="btn text-white" style="background-color:#072d5a;" data-dismiss="modal">No</a>
      </div>
    </div>
  </div>
</div>
    
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
        <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
        <script>
            $(function() {
                $('[data-toggle="tooltip"]').tooltip()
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

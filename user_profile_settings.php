<?php
session_start();
include 'databases/config.php';
if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];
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
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>::Settings::</title>
        <link rel="stylesheet" href="css/font-awesome.css" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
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
            <div class="nav-item active">
                <a href="user_settings_page.php" class="nav-link">
                    <i class="fa fa-cog fa-fw"></i><span>Settings</span>
                </a>
            </div>
        </div>

        <div id="content--wrapper" class="collapsed">
            <div class="page--content">
                <div class="new--project--page projects--grid setting--page">
                    <div class="projects--list">
                        <div class="project--filters top--bar">

  <div class="container">
    <div class="row">
      <div class="col">
        <nav aria-label="breadcrumb" class="bg-light rounded-3 p-3 mb-4">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="user_settings_page.php">SETTINGS</a></li>
            <li class="breadcrumb-item active" aria-current="page">User Profile</li>
          </ol>
        </nav>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-body text-center mt-3">
            <?php
            if (!empty($member_image)) {
              echo '<img id="imagePreview" src="'.$member_image.'" alt="avatar"
              class="rounded-circle img-fluid" style="width: 150px; height: 150px;">';
            } else {
            echo '<img src="images/default.jpg" alt="avatar"
              class="rounded-circle img-fluid" style="width: 150px; height: 150px;">';
            }
            ?>
            <h5 class="my-3"><?php echo $member_name; ?></h5>
            <p class="text-muted mb-1"><?php echo $member_role; ?></p>
            <p class="text-muted mb-4">Beetle Media Group</p>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-body">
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
  </div>

        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
        <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
</body>
</html>
<?php
    }
} else {
    header('location: index.php');
}
$conn->close();
?>

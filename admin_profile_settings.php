<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];

    // Use prepared statement to select user by name
    $stmt = $conn->prepare("SELECT * FROM members WHERE member_name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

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
        <link rel="stylesheet" href="css/lightbox.css" />
        <link rel="stylesheet" href="css/daterangepicker.css" />
        <link rel="stylesheet" href="css/bootstrap-reboot.min.css" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="css/bootstrap-grid.min.css" />
        <link rel="stylesheet" href="css/bootstrap.min.css" />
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
                              <li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
                            </ol>
                            </h3>
                        </div>
                    <div class="container">
                        <form action="admin_update_members.php" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-sm-12 col-lg-4">
                                <div class="client--history">
        <img id="imagePreview" src="<?php echo ($member_image) ? htmlspecialchars($member_image) : 'images/default.jpg'; ?>" class="rounded-circle" style="min-width: 350px; min-height: 350px;">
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
                <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($member_name); ?>" required>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group mb-3">
                <label>Email</label>
                <input type="text" class="form-control" name="email" value="<?php echo htmlspecialchars($member_email); ?>" required>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group mb-3">
                <label>Mobile Number</label>
                <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
            </div>
        </div>
        <div class="col-6">
            <div class="form-group mb-3">
                <label>Date of Birth</label>
                <input type="date" class="form-control" name="date" value="<?php echo htmlspecialchars($dateOfBirth); ?>">
            </div>
        </div>
        <div class="col-6">
            <div class="form-group mb-3">
                <label>Date of Joining</label>
                <input type="date" class="form-control" name="doj" value="<?php echo htmlspecialchars($dateOfJoining); ?>">
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label>Employee Code</label>
                <input type="text" class="form-control" name="emp_code" value="<?php echo htmlspecialchars($empCode); ?>" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label>Emergency Number</label>
                <input type="text" class="form-control" name="emc_no" value="<?php echo htmlspecialchars($emcNo); ?>" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label>Aadhar Number</label>
                <input type="text" class="form-control" name="aadhar" value="<?php echo htmlspecialchars($aadhar); ?>" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label>Salary</label>
                <input type="text" class="form-control" name="salary" value="<?php echo htmlspecialchars($salary); ?>" />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label>Current Address</label>
                <textarea class="form-control" rows="4" name="current_address"><?php echo htmlspecialchars($currentAddress); ?></textarea>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label>Permanent Address</label>
                <textarea class="form-control" rows="4" name="permanent_address"><?php echo htmlspecialchars($permanentAddress); ?></textarea>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group mb-3">
                <label>Role</label>
                <select class="form-control" name="role" required>
                    <option value="">--Select Role--</option>
                    <option value="Human Resource(HR)" <?php echo ($member_role == 'Human Resource(HR)') ? 'selected' : ''; ?>>Human Resource(HR)</option>
                    <option value="Project Manager" <?php echo ($member_role == 'Project Manager') ? 'selected' : ''; ?>>Project Manager</option>
                    <option value="Online Bidder" <?php echo ($member_role == 'Online Bidder') ? 'selected' : ''; ?>>Online Bidder</option>
                    <option value="Web Developer" <?php echo ($member_role == 'Web Developer') ? 'selected' : ''; ?>>Web Developer</option>
                    <option value="Graphic Designer" <?php echo ($member_role == 'Graphic Designer') ? 'selected' : ''; ?>>Graphic Designer</option>
                    <option value="Video Editor" <?php echo ($member_role == 'Video Editor') ? 'selected' : ''; ?>>Video Editor</option>
                    <option value="PHP Developer" <?php echo ($member_role == 'PHP Developer') ? 'selected' : ''; ?>>PHP Developer</option>
                    <option value="Seo Executive" <?php echo ($member_role == 'Seo Executive') ? 'selected' : ''; ?>>Seo Executive</option>
                    <option value="Sales and Marketing Executive" <?php echo ($member_role == 'Sales and Marketing Executive') ? 'selected' : ''; ?>>Sales and Marketing Executive</option>
                    <option value="Field Sales Executive" <?php echo ($member_role == 'Field Sales Executive') ? 'selected' : ''; ?>>Field Sales Executive</option>
                </select>
            </div>
        </div>
        <div class="col-12">
            <div class="float-right mb-3 mr-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-floppy-o" aria-hidden="true"></i> Save Changes
                </button>
            </div>
        </div>
                            </form>
                        </div>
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

        <script src="js/jquery.min.js"></script>
        <script src="js/popper.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/select-js.js"></script>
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
    echo "No records found for user: $name";
}

// Close the statement
$stmt->close();
} else {
header('location: index.php');
exit();
}

$conn->close();
?>
<?php
    session_start();
    date_default_timezone_set('Asia/Kolkata');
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
    <title>::Leaves::</title>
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
            <li class="nav-item active">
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
            <div class="projects--grid new--project--page">
                <div class="projects--list">
                <form method="post" class="mb-2">
                        <div class="row mb-3 mx-0 custom-shadow align-items-center">
                            <div class="col-sm-3 col-lg-4">
                                <h4 class="page--title">
                                ADD LEAVES
                            </h4>
                            </div>
                            <div class="form-group mb-0 col-sm-4 col-lg-3">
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
                            <div class="form-group mb-0 col-sm-4 col-lg-4">
                                <?php
                                $selectedMonth = isset($_POST['start']) ? $_POST['start'] : date('Y-m');
                                ?>
                                <input type="month" class="form-control" id="start" name="start" value="<?php echo htmlspecialchars($selectedMonth); ?>">
                            </div>

                        <div class="col-sm-1 col-lg-1">
                            <input type="submit" value="View" class="btn viewdata" name="submit">
                        </div>
                        </div>
                    </form>
                    <form id="myForm" action="admin_leaves_add.php" method="post" novalidate>

                        <div class="step active" id="step1">
                            <div class="row add-leave-row custom-shadow">
                                <div class="col-lg-2 col-md-3 leave-label pt-2 p-0">
                                    <label for="field1">Choose Leave Type:</label>
                                </div>
                                <div class="col-lg-8 col-md-5 leave-input">
                                    <select name="field1" id="field1" class="form-control" required>
                                        <option value="">Select Leave Type</option>
                                        <option value="short leave">Short Leave</option>
                                        <option value="half day leave">Half Day</option>
                                        <option value="full day leave">Full Day Leave</option>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-4 leave-buttons">
                                    <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next " style="float: right;">Next</button>
                                </div>

                                        </div>
                            </div>

                        <div class="step" id="step2">
                            <div class="row add-leave-row custom-shadow">
                                <div class="col-lg-2 col-md-3 leave-label pt-2">
                                    <label for="field2">Start Date:</label>
                                </div>

                                <div class="col-lg-8 col-md-4 leave-input">
                                <input type="date" class="form-control" id="field2" name="field2" required>                                
                                </div>

                                <div class="col-lg-2 col-md-5 leave-buttons">                              
                                    <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous" >Previous</button>
                                    <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next " style="float: right;">Next</button>
                                </div>
                            </div>
                          
                            </div>

                        <div class="step" id="step3">
                            <div class="row add-leave-row custom-shadow">
                                <div class="col-lg-2 col-md-3 leave-label pt-2">
                                <label for="field3">End Date:</label>
                                </div>

                                <div class="col-lg-8 col-md-4 leave-input">
                                <input type="date" class="form-control" id="field3" name="field3">
                                </div>

                                <div class="col-lg-2 col-md-5 leave-buttons">
                                <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous" >Previous</button>
                                <button type="button" id="nxtBtn" onclick="nextStep()" class="btn btn-next" style="float: right;">Next</button>
                               </div>
                            </div>
                           
                        </div>

                        <div class="step" id="step4">
                        <div class="row add-leave-row custom-shadow">
                            <div class="col-lg-2 col-md-3 leave-label pb-5 mb-5 pt-2">
                            <label for="field4">Description:</label>
                            </div>

                            <div class="col-lg-8 col-md-4 leave-input mb-5 pb-4">
                                <div class="text--editor show--editor">
                                    <textarea class="form-control" name="field4" id="field4"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-5 leave-buttons mb-auto mt-1">
                            <button type="button" id="prevBtn" onclick="prevStep()" class="btn btn-previous " >Previous</button>
                            <button type="button" id="submitBtn" onclick="submitForm()" class="btn btn-submitBtn " style="float: right;">Submit</button>

                            </div>
                        </div>

                        </div>

                       
                    </form>
<?php
if (isset($_POST['submit'])) {
    $selectedMonth = $_POST['start'];
    $selectedUser = $_POST['member'];
    
    // Assigning values to variables
    $month = date('m', strtotime($selectedMonth));
    $year = date('Y', strtotime($selectedMonth));

    $sql = "SELECT * FROM leave_applications WHERE MONTH(start_date) = ? AND YEAR(start_date) = ? AND user_name = ?";
    $stmt = $conn->prepare($sql);

    // Passing variables by reference to bind_param
    $stmt->bind_param("iis", $month, $year, $selectedUser);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo '<h3 class="my-4 font-color">Leaves of ' . date('F', strtotime($selectedMonth)) . ' ' . date('Y', strtotime($selectedMonth)) . ':</h3>';
        echo '<div class="table-responsive custom-shadow">';
        echo '<table class="table table-bordered">';
        echo '<thead>';
        echo '<tr>';
        echo '<th>S.No.</th>';
        echo '<th>Name</th>';
        echo '<th>Leave Type</th>';
        echo '<th>Start Date</th>';
        echo '<th>End Date</th>';
        echo '<th>Description</th>';
        echo '<th>Status</th>';
        echo '<th>Approval</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        $serialNumber = 1;
        while ($leaveApplication = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . '<b>' . $serialNumber . '</b>' . '</td>';
            echo '<td class="' . ($leaveApplication["user_name"] ? '' : 'text-danger') . '">' . ($leaveApplication["user_name"] ? $leaveApplication["user_name"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["leave_type"] ? '' : 'text-danger') . '">' . ($leaveApplication["leave_type"] ? $leaveApplication["leave_type"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["start_date"] ? '' : 'text-danger') . '">' . ($leaveApplication["start_date"] ? $leaveApplication["start_date"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["end_date"] ? '' : 'text-danger') . '">' . ($leaveApplication["end_date"] ? $leaveApplication["end_date"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["description"] ? '' : 'text-danger') . '">' . ($leaveApplication["description"] ? $leaveApplication["description"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["status"] ? '' : 'text-danger') . '">' . ($leaveApplication["status"] ? $leaveApplication["status"] : 'Pending Approval') . '</td>';
            echo '<td class="text-center"><button class="btn btn-accept" style="min-width: 100px;"  data-toggle="modal" data-target="#responseModal' . $leaveApplication['id'] . '">Response</button></td>';
            echo '</tr>';

            // Modal for each leave application
            echo '<div class="modal fade" id="responseModal' . $leaveApplication['id'] . '" tabindex="-1" role="dialog" aria-labelledby="responseModalLabel" aria-hidden="true">';
            echo '<div class="modal-dialog">';
            echo '<div class="modal-content">';
            echo '<div class="modal-header">';
            echo '<h4 class="modal-title" id="responseModalLabel">Leave Response</h4>';
            echo '<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>';
            echo '</div>';
            echo '<div class="modal-body">';
            echo '<p class="font-color" style="font-weight:400;">Did you want to Approve the Leave</p>';
            echo '</div>';
            echo '<div class="modal-footer">';
            echo '<button type="button" class="btn btn-modal" data-dismiss="modal" onclick="disApprove(' . $leaveApplication['id'] . ')">No</button>';
            echo '<button type="button" class="btn btn-modal" data-dismiss="modal" onclick="approve(' . $leaveApplication['id'] . ')">Yes</button>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';

            $serialNumber++;
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    } else {
        echo '<p class="text-center font-color" style="font-weight:400;">No Leave Applications Found for This Month and User.</p>';
    }
} else {
    $currentMonth = date('m');
    $currentYear = date('Y');

    // SQL query to retrieve leave applications for the current month
    $sql = "SELECT * FROM leave_applications WHERE MONTH(start_date) = ? AND YEAR(start_date) = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $currentMonth, $currentYear);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any leave applications for the current month
    if ($result->num_rows > 0) {
        echo '<h3 class="my-4 font-color">Leaves of ' . date('F') . ' ' . date('Y') . ':</h3>';
        echo '<div class="table-responsive custom-shadow">';
        echo '<table class="table table-bordered">';
        echo '<thead>';
        echo '<tr>';
        echo '<th>S.No.</th>';
        echo '<th>Name</th>';
        echo '<th>Leave Type</th>';
        echo '<th>Start Date</th>';
        echo '<th>End Date</th>';
        echo '<th>Description</th>';
        echo '<th>Status</th>';
        echo '<th>Approval</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        $serialNumber = 1;
        while ($leaveApplication = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . '<b>' . $serialNumber . '</b>' . '</td>';
            echo '<td class="' . ($leaveApplication["user_name"] ? '' : 'text-danger') . '">' . ($leaveApplication["user_name"] ? $leaveApplication["user_name"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["leave_type"] ? '' : 'text-danger') . '">' . ($leaveApplication["leave_type"] ? $leaveApplication["leave_type"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["start_date"] ? '' : 'text-danger') . '">' . ($leaveApplication["start_date"] ? $leaveApplication["start_date"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["end_date"] ? '' : 'text-danger') . '">' . ($leaveApplication["end_date"] ? $leaveApplication["end_date"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["description"] ? '' : 'text-danger') . '">' . ($leaveApplication["description"] ? $leaveApplication["description"] : 'Pending') . '</td>';
            echo '<td class="' . ($leaveApplication["status"] ? '' : 'text-danger') . '">' . ($leaveApplication["status"] ? $leaveApplication["status"] : 'Pending Approval') . '</td>';
            echo '<td class="text-center"><button class="btn btn-accept" style="min-width: 100px;"  data-toggle="modal" data-target="#responseModal' . $leaveApplication['id'] . '">Response</button></td>';
            echo '</tr>';

            // Modal for each leave application
            echo '<div class="modal fade" id="responseModal' . $leaveApplication['id'] . '" tabindex="-1" role="dialog" aria-labelledby="responseModalLabel" aria-hidden="true">';
            echo '<div class="modal-dialog">';
            echo '<div class="modal-content">';
            echo '<div class="modal-header">';
            echo '<h4 class="modal-title" id="responseModalLabel">Leave Response</h4>';
            echo '<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>';
            echo '</div>';
            echo '<div class="modal-body">';
            echo '<p class="font-color" style="font-weight:400;">Did you want to Approve the Leave</p>';
            echo '</div>';
            echo '<div class="modal-footer">';
            echo '<button type="button" class="btn btn-modal" data-dismiss="modal" onclick="disApprove(' . $leaveApplication['id'] . ')">No</button>';
            echo '<button type="button" class="btn btn-modal" data-dismiss="modal" onclick="approve(' . $leaveApplication['id'] . ')">Yes</button>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';

            $serialNumber++;
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    } else {
        echo '<p class="text-center font-color" style="font-weight:400;">No Leave Applications Found for ' . date('F') . ' ' . date('Y') . '.</p>';
    }
}
?>

</div>
            </div>
        </div>
    </div>

    <script>
        function disApprove(leaveId) {
            $.ajax({
                type: "POST",
                url: "disApprove.php",
                data: {
                    leaveId: leaveId
                },
                success: function(response) {
                    window.location.href = 'admin_leaves_page.php';
                },
                error: function(xhr, status, error) {
                    console.error("Error: " + error);
                }
            });
        }

        function approve(leaveId) {
            $.ajax({
                type: "POST",
                url: "approve.php",
                data: {
                    leaveId: leaveId
                },
                success: function(response) {
                    window.location.href = 'admin_leaves_page.php';
                },
                error: function(xhr, status, error) {
                    console.error("Error: " + error);
                }
            });
        }
    
    </script>
    <script>
        let currentStep = 1;
        function nextStep() {
            if (currentStep < 4) {
                document.getElementById(`step${currentStep}`).classList.remove('active');
                currentStep++;
                document.getElementById(`step${currentStep}`).classList.add('active');
            }
            if (currentStep > 3) {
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
</script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        $('[data-fancybox="gallery"]').fancybox({
            buttons: [

                "fullScreen",
                "close"
            ],
            loop: true,
            protect: true
        });


        $('#sidebar').on('click', function() {
            $(this).toggleClass('collapsed');
            $('#content--wrapper').toggleClass('collapsed');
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

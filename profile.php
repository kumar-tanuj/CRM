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
    $currentDateTime = date('Y-m-d H:i:s');
    $formattedDate = date('l, F j, Y', strtotime($currentDateTime));
    $current_date = date("Y-m-d");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>::Profile::</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="shortcut icon" type="image/icon" href="https://beetlemediagroup.com/wp-content/uploads/2023/07/cropped-fav-icon.png">
    <style>
        body {
            background-color: #072d5a;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #BA68C8;
        }

        .profile-button {
            background: rgb(99, 39, 120);
            box-shadow: none;
            border: none;
        }

        .profile-button:hover {
            background: #682773;
        }

        .profile-button:focus {
            background: #682773;
            box-shadow: none;
        }

        .profile-button:active {
            background: #682773;
            box-shadow: none;
        }

        .back:hover {
            color: #682773;
            cursor: pointer;
        }

        .labels {
            font-size: 11px;
        }

        .add-experience:hover {
            background: #BA68C8;
            color: #fff;
            cursor: pointer;
            border: solid 1px #BA68C8;
        }
    </style>
</head>
<body>

<?php
$result = $conn->query("SELECT * FROM members WHERE member_name = '$name'");
                                                        
if ($result->num_rows > 0) {
    $resultRow = $result->fetch_assoc();
}
?>
<div class="container rounded bg-white mt-4 mb-4">
    <div class="row border p-1">
        <div class="col-md-3 border-right">
            <h3 class="text-center">User Profile</h3>
            <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                <img class="rounded-circle mt-5" width="150px" height="150px" src="<?php echo $resultRow['image']; ?>">
                <span class="font-weight-bold"><?php echo $resultRow['member_name']; ?></span>
                <span class="text-black-50"><?php echo $resultRow['email']; ?></span>
            </div>
        </div>
        <div class="col-md-5 border-right">
            <div class="">
                <div class="row">
                    <div class="col-md-12"><label class="labels">Name</label><span class="form-control"><?php echo $resultRow['member_name']; ?></span></div>
                </div>
                <div class="row mt-3">
                <div class="col-md-12"><label class="labels">Date of Birth</label><span class="form-control"><?php echo $resultRow['dob']; ?></span></div>
                    <div class="col-md-12"><label class="labels">Date of Joining</label><span class="form-control"><?php echo $resultRow['doj']; ?></span></div>
                    <div class="col-md-12"><label class="labels">Email ID</label><span class="form-control"><?php echo $resultRow['email']; ?></span></div>
                    <div class="col-md-12"><label class="labels">Role</label><span class="form-control"><?php echo $resultRow['role']; ?></span></div>
                    <div class="col-md-12"><label class="labels">Mobile Number</label><span class="form-control"><?php echo $resultRow['contact_no']; ?></span></div>
                    <div class="col-md-12"><label class="labels">Emergency Number</label><span class="form-control"><?php echo $resultRow['emc_no']; ?></span></div>
                    <div class="col-md-12"><label class="labels">Aadhar Number</label><span class="form-control"><?php echo $resultRow['aadhar']; ?></span></div>
                    <div class="col-md-12"><label class="labels">Current Address</label><span class="form-control"><?php echo $resultRow['current_address']; ?></span></div>
                    <div class="col-md-12"><label class="labels">Permanent Address</label><span class="form-control"><?php echo $resultRow['permanent_address']; ?></span></div>

                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="">
                <div class="d-flex justify-content-between align-items-center experience"><span>Company Name</span><span class="border px-3 p-1 add-experience">BMG</span></div><br>
                <div class="col-md-12"><span class="form-control">Beetle Media Group</span></div> <br>
                <div class="col-md-12"><span class="form-control"> - we empower small business owners and SME’s for growth and scale to reach their true potential.</span></div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
} else {
    echo header('location: index.php');
} 
$conn->close();
?>
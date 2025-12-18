<?php
session_start();
include 'databases/config.php';
if ($_SESSION['SID'] == session_id()) {
if (isset($_POST['userId'])) {
    $userID = $_POST['userId'];

    $stmt = $conn->prepare("SELECT * FROM members WHERE members_id = ?");
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
    } else {
        echo "User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>

        <form action="admin_member_update.php" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-sm-12 col-lg-4">
            <div class="client--history">
            <img id="imagePreview" src="<?php echo $row['image'] ? $row['image'] : 'images/default.jpg'; ?>" class="rounded" style="max-width: 100%; max-height: 200px;">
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
                <input type="text" class="form-control" name="name" value="<?php echo $row['member_name']; ?>" required>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group mb-3">
                <label>Email</label>
                <input type="text" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group mb-3">
                <label>Mobile Number</label>
                <input type="text" class="form-control" name="phone" value="<?php echo $row['contact_no']; ?>">
            </div>
        </div>
        </div>
        </div>

        <div class="row mx-3">
        <div class="col-6">
            <div class="form-group mb-3">
                <label>Date of Birth</label>
                <input type="date" class="form-control" name="date" value="<?php echo $row['dob']; ?>">
            </div>
        </div>
        <div class="col-6">
            <div class="form-group mb-3">
                <label>Date of Joining</label>
                <input type="date" class="form-control" name="doj" value="<?php echo $row['doj']; ?>">
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label>Employee Code</label>
                <input type="text" class="form-control" name="emp_code" value="<?php echo $row['emp_code']; ?>" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label>Emergency Number</label>
                <input type="text" class="form-control" name="emc_no" value="<?php echo $row['emc_no']; ?>" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label>Aadhar Number</label>
                <input type="text" class="form-control" name="aadhar" value="<?php echo $row['aadhar']; ?>" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label>Salary</label>
                <input type="text" class="form-control" name="salary" value="<?php echo $row['salary']; ?>" />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label>Current Address</label>
                <textarea class="form-control" rows="4" name="current_address"><?php echo $row['current_address']; ?></textarea>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label>Permanent Address</label>
                <textarea class="form-control" rows="4" name="permanent_address"><?php echo $row['permanent_address']; ?></textarea>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group mb-3">
                <label>Role</label>
                <select class="form-control" name="role" required>
                    <option value="">--Select Role--</option>
                    <option value="Human Resource(HR)" <?php echo ($row['role'] == 'Human Resource(HR)') ? 'selected' : ''; ?>>Human Resource(HR)</option>
                    <option value="Project Manager" <?php echo ($row['role'] == 'Project Manager') ? 'selected' : ''; ?>>Project Manager</option>
                    <option value="Online Bidder" <?php echo ($row['role'] == 'Online Bidder') ? 'selected' : ''; ?>>Online Bidder</option>
                    <option value="Web Developer" <?php echo ($row['role'] == 'Web Developer') ? 'selected' : ''; ?>>Web Developer</option>
                    <option value="Graphic Designer" <?php echo ($row['role'] == 'Graphic Designer') ? 'selected' : ''; ?>>Graphic Designer</option>
                    <option value="Video Editor" <?php echo ($row['role'] == 'Video Editor') ? 'selected' : ''; ?>>Video Editor</option>
                    <option value="PHP Developer" <?php echo ($row['role'] == 'PHP Developer') ? 'selected' : ''; ?>>PHP Developer</option>
                    <option value="Seo Executive" <?php echo ($row['role'] == 'Seo Executive') ? 'selected' : ''; ?>>Seo Executive</option>
                    <option value="Sales and Marketing Executive" <?php echo ($row['role'] == 'Sales and Marketing Executive') ? 'selected' : ''; ?>>Sales and Marketing Executive</option>
                    <option value="Field Sales Executive" <?php echo ($row['role'] == 'Field Sales Executive') ? 'selected' : ''; ?>>Field Sales Executive</option>
                </select>
            </div>
        </div>
        <input type="hidden" name="userID" id="userID" value="<?php echo $userID; ?>">
        <div class="col-12">
            <div class="float-right mb-3 mr-3">
                <button type="submit" class="btn btn-primary" name="submit">
                    <i class="fa fa-floppy-o" aria-hidden="true"></i> Save Changes
                </button>
            </div>
        </div>
            </div>
    </form>

    
    </body>
</html>
<?php
} else {
    header('location: index.php');
}

$conn->close();
?>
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
  $empCode = $row['emp_code'];
  $emcNo = $row['emc_no'];
  $aadhar = $row['aadhar'];
  $currentAddress = $row['current_address'];
  $permanentAddress = $row['permanent_address'];
  $member_image = $row['image'];
?>


  <form action="admin_update_profile.php" method="post" enctype="multipart/form-data">
    <div class="row">
      <div class="col-sm-12 col-lg-4">
        <div class="client--history">
          <img id="imagePreview" src="<?php echo ($member_image) ? htmlspecialchars($member_image) : 'images/default.jpg'; ?>" class="rounded-circle" style="max-width: 100%; max-height: 200px;">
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
              <span class="form-control"><?php echo htmlspecialchars($member_name); ?></span>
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
        </div>
      </div>
        <div class="row mx-3">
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
          <div class="col-sm-4">
            <div class="form-group mb-3">
              <label>Employee Code</label>
              <input type="text" class="form-control" name="emp_code" value="<?php echo htmlspecialchars($empCode); ?>" />
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group mb-3">
              <label>Emergency Number</label>
              <input type="text" class="form-control" name="emc_no" value="<?php echo htmlspecialchars($emcNo); ?>" />
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group mb-3">
              <label>Aadhar Number</label>
              <input type="text" class="form-control" name="aadhar" value="<?php echo htmlspecialchars($aadhar); ?>" />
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
            <div class="float-right mb-3 mr-3">
              <button type="submit" class="btn btn-primary">
                <i class="fa fa-floppy-o" aria-hidden="true"></i> Save Changes
              </button>
            </div>
          </div>
        </div>
  </form>

<?php
} else {
  echo "No Data Found";
}
} else {
    header('location: index.php');
    exit();
} 
$conn->close();
?>
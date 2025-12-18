<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    $name = $_SESSION["user_name"];
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Retrieve form datay
        $new_name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $dateOfBirth = $_POST['date'];
        $dateOfJoining = $_POST['doj'];
        $empCode = $_POST['emp_code'];
        $emcNo = $_POST['emc_no'];
        $aadhar = $_POST['aadhar'];
        $currentAddress = $_POST['current_address'];
        $permanentAddress = $_POST['permanent_address'];

        // Retrieve the previous image path from the database
        $getImageQuery = $conn->prepare("SELECT image FROM members WHERE member_name = ?");
        $getImageQuery->bind_param("s", $name);
        $getImageQuery->execute();
        $result = $getImageQuery->get_result();
        $row = $result->fetch_assoc();
        $previousImage = $row['image'];
        $getImageQuery->close();

// Check if a new photo is uploaded
if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
    $target_dir = "members/";
    $original_filename = $_FILES["photo"]["name"];
    $extension = pathinfo($original_filename, PATHINFO_EXTENSION);
    $target_file = $target_dir . $name . "." . $extension;
    move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);

    // Update the image path in the database
    $updateImageQuery = $conn->prepare("UPDATE members SET image = ? WHERE member_name = ?");
    $updateImageQuery->bind_param("ss", $target_file, $name);
    $updateImageQuery->execute();
    $updateImageQuery->close();

    // Delete the previous image if it exists and is not the default image
    if ($previousImage != 'members/' . $name . '.' . $extension && file_exists($previousImage)) {
        unlink($previousImage);
    }
}

        // Update member information in the database
        $updateQuery = $conn->prepare("UPDATE members SET email=?, contact_no=?, dob=?, doj=?, emp_code=?, emc_no=?, aadhar=?, current_address=?, permanent_address=? WHERE member_name = ?");
        $updateQuery->bind_param("ssssssssss", $email, $phone, $dateOfBirth, $dateOfJoining, $empCode, $emcNo, $aadhar, $currentAddress, $permanentAddress, $name);

        if ($updateQuery->execute()) {
            echo "<script>alert('Member information updated successfully!'); window.location='admin_dashboard.php';</script>";
        } else {
            echo "Error updating member information: " . $updateQuery->error;
        }

        // Close the statement
        $updateQuery->close();
    } else {
        echo "Invalid request";
    }
} else {
    header('location: index.php');
}

$conn->close();
?>

<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Retrieve form data
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $dateOfBirth = $_POST['date'];
        $dateOfJoining = $_POST['doj'];
        $role = $_POST['role'];
        $empCode = $_POST['emp_code'];
        $emcNo = $_POST['emc_no'];
        $aadhar = $_POST['aadhar'];
        $salary = $_POST['salary'];
        $currentAddress = $_POST['current_address'];
        $permanentAddress = $_POST['permanent_address'];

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
        }

        // Update member information in the database
        $updateQuery = $conn->prepare("UPDATE members SET email=?, contact_no=?, dob=?, doj=?, role=?, emp_code=?, emc_no=?, aadhar=?, salary=?, current_address=?, permanent_address=? WHERE member_name = ?");
        $updateQuery->bind_param("ssssssssssss", $email, $phone, $dateOfBirth, $dateOfJoining, $role, $empCode, $emcNo, $aadhar, $salary, $currentAddress, $permanentAddress, $name);
        
        if ($updateQuery->execute()) {
            echo "<script>alert('Member information updated successfully!'); window.location='admin_profile_settings.php';</script>";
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

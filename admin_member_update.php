<?php
session_start();
include 'databases/config.php';
if ($_SESSION['SID'] == session_id()) {
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userID'])) {
    $userID = filter_var($_POST['userID'], FILTER_VALIDATE_INT);

    if ($userID !== false) {
            $name = $conn->real_escape_string($_POST['name']);
            $email = $conn->real_escape_string($_POST['email']);
            $phone = $conn->real_escape_string($_POST['phone']);
            $dateOfBirth = $conn->real_escape_string($_POST['date']);
            $dateOfJoining = $conn->real_escape_string($_POST['doj']);
            $empCode = $conn->real_escape_string($_POST['emp_code']);
            $emcNo = $conn->real_escape_string($_POST['emc_no']);
            $aadhar = $conn->real_escape_string($_POST['aadhar']);
            $salary = $conn->real_escape_string($_POST['salary']);
            $currentAddress = $conn->real_escape_string($_POST['current_address']);
            $permanentAddress = $conn->real_escape_string($_POST['permanent_address']);
            $role = $conn->real_escape_string($_POST['role']);

            if ($_FILES['photo']['error'] == 0) {
                $photoTmpName = $_FILES['photo']['tmp_name'];
                $photoName = $_FILES['photo']['name'];
                $photoPath = "members/" . $photoName;

                move_uploaded_file($photoTmpName, $photoPath);

                $updateImageQuery = "UPDATE members SET image='$photoPath' WHERE members_id = $userID";
                $conn->query($updateImageQuery);
            }

            $updateQuery = "UPDATE members SET 
                            member_name='$name', 
                            email='$email', 
                            contact_no='$phone', 
                            dob='$dateOfBirth', 
                            doj='$dateOfJoining', 
                            emp_code='$empCode', 
                            emc_no='$emcNo', 
                            aadhar='$aadhar', 
                            salary='$salary', 
                            current_address='$currentAddress', 
                            permanent_address='$permanentAddress', 
                            role='$role' 
                            WHERE members_id = $userID";

            if ($conn->query($updateQuery) === TRUE) {
                echo "<script>alert('Member information updated successfully!'); window.location='admin_settings_users.php';</script>";
        } else {
            echo "<script>alert('Request Unsuccessfull!'); window.location='admin_settings_users.php';</script>";
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "<script>alert('Invalid user ID!'); window.location='admin_settings_users.php';</script>";
    }
} else {
    echo "<script>alert('Invalid Request!'); window.location='admin_settings_users.php';</script>";
}
} else {
    header('location: index.php');
    exit();
}
$conn->close();
?>
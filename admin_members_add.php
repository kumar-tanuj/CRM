<?php
session_start();
include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $dateOfBirth = $conn->real_escape_string($_POST['date']);
        $dateOfJoining = $conn->real_escape_string($_POST['doj']);
        $role = $conn->real_escape_string($_POST['role']);
        $empCode = $conn->real_escape_string($_POST['emp_code']);
        $emcNo = $conn->real_escape_string($_POST['emc_no']);
        $aadhar = $conn->real_escape_string($_POST['aadhar']);
        $salary = $conn->real_escape_string($_POST['salary']);
        $currentAddress = $conn->real_escape_string($_POST['current_address']);
        $permanentAddress = $conn->real_escape_string($_POST['permanent_address']);

        $imageFileType = "";
        $target_file = "";

        if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
            $target_dir = "members/"; 
            $original_filename = $_FILES["photo"]["name"];
            $extension = pathinfo($original_filename, PATHINFO_EXTENSION);
            $target_file = $target_dir . $name . "." . $extension;
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            if (isset($_POST["submit"])) {
                $check = getimagesize($_FILES["photo"]["tmp_name"]);
                if ($check !== false) {
                    $uploadOk = 1;
                } else {
                    $uploadOk = 0;
                }
            }

            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                $uploadOk = 0;
            }
            if ($uploadOk == 0) {
                echo "<script>alert('Sorry, your file was not uploaded.')</script>";
            } else {
                move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
            }
        }

        $sql = "INSERT INTO members (emp_code, member_name, dob, doj, email, contact_no, emc_no, aadhar, current_address, permanent_address, image, role, salary)
        VALUES ('$empCode', '$name', '$dateOfBirth', '$dateOfJoining', '$email', '$phone', '$emcNo', '$aadhar', '$currentAddress', '$permanentAddress', '$target_file', '$role', '$salary')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Member Added Successfully!!'); window.location='admin_members_page.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
} else {
    header('location: index.php');
    exit();
}
$conn->close();
?>

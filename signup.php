<?php
session_start();

include 'databases/config.php';

if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];
function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = validate_input($_POST['name']);
    $email = validate_input($_POST['email']);
    $pass = validate_input($_POST['password']);

    $sql = "INSERT INTO users (name, email, password, image, role) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    $nullVar = NULL;
    
    $stmt->bind_param("sssbb", $name, $email, $pass, $nullVar, $nullVar);

    if ($stmt->execute()) {
        $stmt->close();
        header("location: index.php");
        exit();
    } else {
        $stmt->close();
        echo "<script>alert('Registration not done!')</script>";
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/icon" href="https://beetlemediagroup.com/wp-content/uploads/2023/07/cropped-fav-icon.png">
    <title>::SIGNUP::</title>
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="css/lightbox.css">
    <link rel="stylesheet" href="css/select2.min.css">
    <link rel="stylesheet" href="css/font-awesome.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/daterangepicker.css">
    <link rel="stylesheet" href="css/bootstrap-grid.min.css">
    <link rel="stylesheet" href="css/bootstrap-reboot.min.css">
</head>

<body>
    <section class="login--page">
        <div class="image--wrap">
            <img src="images/login_bg.jpg" alt="...">
        </div>
        <div class="form--div">
            <div class="team--logo">
            <img class="img-fluid" src="https://cdn-jogpn.nitrocdn.com/QzoMRwXwRfUwAGesYDApxgFaZnhtLCok/assets/images/optimized/rev-527d7fd/beetlemediagroup.com/wp-content/uploads/2023/07/BMG-Logo-new-1.png">
            </div>
            <h2 class="text-center">Don't have an account? <br/>Sign up free</h2>
            <p class="text-center">Please enter your details to register for new account</p>
            <div id="alert-container"></div>
            <form id="signupForm" action="" method="post" onsubmit="return validateForm()">
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Enter Your Name" name="name">
                </div>
                <div class="form-group">
                    <input type="email" class="form-control" placeholder="Enter email address" name="email">
                </div>
                <div class="form-group">
                <div class="input-group mb-3">
                        <input type="password" class="form-control" placeholder="Enter your password" name="password" id="password">
                        <div class="input-group-append">
                            <span class="input-group-text" id="toggle-password" onclick="togglePasswordVisibility()">
                                <i class="fa fa-eye" aria-hidden="true"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Create Account</button>
                
                <p class="text-muted text-center">Already have an account. <a href="index.php" class="font-weight-bold">Login here</a></p>
            </form>
        </div>
    </section>

    <script>
    function validateForm() {
                var name = document.forms["signupForm"]["name"].value;
                var email = document.forms["signupForm"]["email"].value;
                var password = document.forms["signupForm"]["password"].value;

                $("#alert-container").html("");

                if (name == "") {
                    showAlert("Name is required.", "danger");
                    return false;
                }

                if (email == "") {
                    showAlert("Email is required.", "danger");
                    return false;
                }

                if (password == "") {
                    showAlert("Password is required.", "danger");
                    return false;
                }

                return true;
            }

            function showAlert(message, type) {
                var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
                    message +
                    '<button type="button" class="close d-flex justify-content-end" data-dismiss="alert" aria-label="Close">' +
                    '<span aria-hidden="true">&times;</span>' +
                    '</button>' +
                    '</div>';

                $("#alert-container").html(alertHtml);
            }

            function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            var togglePassword = document.getElementById("toggle-password");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                togglePassword.innerHTML = '<i class="fa fa-eye-slash" aria-hidden="true"></i>';
            } else {
                passwordInput.type = "password";
                togglePassword.innerHTML = '<i class="fa fa-eye" aria-hidden="true"></i>';
            }
        }
        </script>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/select-js.js"></script>
    <script>
        $(function () {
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
    echo "<script>alert('Session not valid'); window.location='index.php';</script>";
    exit();
}
    
    $conn->close();
}
?>
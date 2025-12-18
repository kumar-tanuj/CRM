<?php
session_start();
include 'databases/config.php';

$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["email"]) && isset($_POST["password"])) {
        $email = $_POST["email"];
        $password = $_POST["password"];

        if (empty($email) || empty($password)) {
            $errors['login'] = "Email and password are required.";
        } else {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
            $stmt->bind_param("ss", $email, $password);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $_SESSION['SID'] = session_id();
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["user_password"] = $user["password"];
                $_SESSION["user_image"] = $user["image"];
                $_SESSION["user_role"] = $user["role"];

                if (isset($_POST["remember"]) && $_POST["remember"] == "on") {
                    setcookie("remember_email", $email, time() + (10 * 365 * 24 * 60 * 60), "/");
                    setcookie("remember_password", $password, time() + (10 * 365 * 24 * 60 * 60), "/");
                } else {
                    setcookie("remember_email", "", time() - 3600, "/");
                    setcookie("remember_password", "", time() - 3600, "/");
                }
                
                if ($user["role"] == "Admin") {
                    header("location: admin_dashboard.php");
                }
                 else {
                    header("location: user_dashboard.php");
                }
                
            } else {
                $errors['login'] = "Invalid Username or Password!";
            }
            
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/icon" href="https://crm.beetlemediagroup.com/images/logo.png">
    <title>::LOGIN::</title>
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
            <img src="images/login_bg.jpg" class="img-fluid animated" alt="...">
        </div>
        <div class="form--div">
            
            <div class="border bg-white px-4 py-5 border custom-shadow" style="border-radius:5px;">
                
            <div class="team--logo text-center">
                <img class="img-fluid" src="images/logo.png">
            </div>
            <h2 class="text-center font-color">Log in to your workspace</h2>
            <p class="text-center font-weight-normal ">Please enter your details to log in to your account</p>

            <?php if (isset($errors['login'])) : ?>
                <div class="mt-2 alert alert-warning alert-dismissible fade show" role="alert">
                    <?php echo $errors['login']; ?>
                    <button type="button" class="close d-flex justify-content-end" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>


            <form method="post">
                <div class="form-group">
                    <input type="email" class="form-control" placeholder="Enter your username or email" name="email" value="<?php echo isset($_COOKIE['remember_email']) ? htmlspecialchars($_COOKIE['remember_email']) : ''; ?>" />
                </div>
                <div class="form-group">
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" placeholder="Enter your password" name="password" value="<?php echo isset($_COOKIE['remember_password']) ? htmlspecialchars($_COOKIE['remember_password']) : ''; ?>" id="password" />
                        <div class="input-group-append">
                            <span class="input-group-text" id="toggle-password" onclick="togglePasswordVisibility()">
                                <i class="fa fa-eye" aria-hidden="true"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" <?php echo isset($_COOKIE['remember_email']) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="remember color">Remember Me</label>
                </div>
                <button type="submit" class="btn btn-logIn">Login</button>
                
                </div>
                
            </form>
        </div>
    </section>

    <script>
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

    function autoCloseAlert() {
        window.setTimeout(function () {
            $(".alert").fadeTo(500, 0).slideUp(500, function () {
                $(this).remove();
            });
        }, 5000);
    }

    showAlert("This alert will automatically close in 5 seconds.", "success");
    autoCloseAlert();
    </script>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/select-js.js"></script>
    
</body>
</html>
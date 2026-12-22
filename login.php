<?php
// Developer: Md Shajib Sikder
    include "connection.php";
    include "navbar.php";
    include "csrf.php";
    ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="styles.css">
        <title>Log in </title>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    </head>
    <body>
        <div class="wrapper">

            <section class="log_img">
                <br>
                <div class="box1">
                   <h6> <br> </h6>
                    <h1 style="text-align: center; font-size: 35px; font-family: 'Lucida Console', 'Lucida Sans Typewriter', Monaco, 'Bitstream Vera Sans Mono', monospace;">Library Management System</h1>
                    <h1 style="text-align: center; font-size: 25px;">User Login Form</h1>
                    <form name="Login" action="" method="post">
                        <?php echo csrf_field(); ?>

<div style="text-align:center;">
    <span style="font-weight:bold; margin-right:10px;">Login for:</span>

    <label style="margin-right:15px; vertical-align: middle;">
        <input type="radio" name="user" value="admin" style="vertical-align: middle; margin-top:-2px;"> Admin
    </label>

    <label style="vertical-align: middle;">
        <input type="radio" name="user" value="student" checked="" style="vertical-align: middle; margin-top:-2px;"> Student
    </label>
</div>

                        <div class="login">
                            <input class="form-control" type="text" id="username" name="username" placeholder="Username" required>
                            <input class="form-control" type="password" id="password" name="password" placeholder="Password" required>
                            <input type="submit" class="btn btn-success" value="Login" name="submit" style="color: rgb(255, 255, 255); width: 80px ; font-size: 16px; opacity:1; height: 40px; font-weight: 700;">
                        </div>
                    </form>
                    <p class="forget">
                        <a style="color: yellow; text-decoration:none;" href="update_password"> Forgot Password</a><br>
                        New to this website? <a style="color:#ffd700;; text-decoration:none;" href="register">Register</a><br>
                    </p>
                </div>

            </section>
            <script>
                (function () {
                    const presets = {
                        admin: { user: 'admin', pass: 'Admin@2026' },
                        student: { user: 'student', pass: 'Student@2026' }
                    };
                    const userInput = document.getElementById('username');
                    const passInput = document.getElementById('password');
                    const radios = document.querySelectorAll('input[name="user"]');

                    function fillCredentials(role) {
                        if (presets[role]) {
                            userInput.value = presets[role].user;
                            passInput.value = presets[role].pass;
                        }
                    }

                    radios.forEach(function (radio) {
                        radio.addEventListener('change', function () {
                            if (this.checked) fillCredentials(this.value);
                        });
                        if (radio.checked) fillCredentials(radio.value);
                    });
                })();
            </script>
            <?php
    if(isset($_POST['submit'])) {
        csrf_verify();

        if($_POST['user'] == 'admin') {

            $count = 0;
        $stmt = mysqli_prepare($db, "SELECT * FROM `admin` WHERE username=? and status='Yes';");
        mysqli_stmt_bind_param($stmt, "s", $_POST['username']);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        $row = mysqli_fetch_assoc($res);
        $count = mysqli_num_rows($res);
        if($count == 0) {
            ?>
         <script type="text/javascript">
           Swal.fire({
  title: "Error!",
  text: "Invalid Username or Password!",
  icon: "error",
  confirmButtonText: "OK",
  confirmButtonColor: "#3085d6"
}).then(() => {
            window.location = "login";
        });
        </script>
            <?php
        }
        else {

            $stored_password = $row['password'];
            if(password_verify($_POST['password'], $stored_password)) {
                $_SESSION['login_admin'] = $_POST['username'];
                $_SESSION['pic'] = $row['pic'];

                ?>

               <script type="text/javascript">
                   Swal.fire({
  title: "Success!",
  text: "Login Successful!",
  icon: "success",
  confirmButtonText: "OK",
  confirmButtonColor: "#3085d6"
}).then(() => {
           window.location = "admin/profile";
       });
               </script>
<?php
            }
            else {
                ?>
                 <script type="text/javascript">
           Swal.fire({
  title: "Error!",
  text: "Invalid Username or Password!",
  icon: "error",
  confirmButtonText: "OK",
  confirmButtonColor: "#3085d6"
}).then(() => {
            window.location = "login";
        });
        </script>

                <?php
            }
        }
        }

        else {

            $count = 0;
            $stmt = mysqli_prepare($db, "SELECT * FROM student WHERE username=?");
            mysqli_stmt_bind_param($stmt, "s", $_POST['username']);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($res);
            $count = mysqli_num_rows($res);
            if($count == 0) {
                ?>
        <script type="text/javascript">
           Swal.fire({
  title: "Error!",
  text: "Invalid Username or Password!",
  icon: "error",
  confirmButtonText: "OK",
  confirmButtonColor: "#3085d6"
}).then(() => {
            window.location = "login";
        });
        </script>
            <?php
        }
        else {

                        $stored_password = $row['password'];
            if($row['status'] == 1) {
                if(password_verify($_POST['password'], $stored_password)) {
                    $_SESSION['login_user'] = $_POST['username'];
                    $_SESSION['pic'] = $row['pic'];

                    ?>
               <script type="text/javascript">
                   Swal.fire({
  title: "Success!",
  text: "Login Successful!",
  icon: "success",
  confirmButtonText: "OK",
  confirmButtonColor: "#3085d6"
}).then(() => {
           window.location = "student/profile";
       });
               </script>
<?php
            }
            else {
                ?>
                <script type="text/javascript">
                    Swal.fire({
  title: "Error!",
  text: "Invalid Username or Password!",
  icon: "error",
  confirmButtonText: "OK",
  confirmButtonColor: "#3085d6"
}).then(() => {
            window.location = "login";
        });
                </script>

                <?php
            }
        }
        elseif($row['status'] == 0) {
            include "send_otp.php";
            if(sendOtp($db, $_POST['username'], $row['email'])) {

?>
               <script type="text/javascript">
                   Swal.fire({
  title: "Error!",
  text: "Your account is not verified yet!",
  icon: "error",
  confirmButtonText: "OK",
  confirmButtonColor: "#3085d6"
}).then(() => {

           window.location = "student/verify_acc";

       });
               </script>
  <?php
            }
            else
                {
?>

<script type="text/javascript">
           Swal.fire({
  title: "Error!",
  text: "Failed to send OTP! Please contact support.",
  icon: "error",
  confirmButtonText: "OK",
  confirmButtonColor: "#3085d6"
}).then(() => {
            window.location = "verify";
        });
        </script>

                    <?php
                }

        }
            else {
                ?>
                <script type="text/javascript">
                    Swal.fire({
  title: "Error!",
  text: "Invalid Username or Password!",
  icon: "error",
  confirmButtonText: "OK",
  confirmButtonColor: "#3085d6"
}).then(() => {
           window.location = "login";
       });
                </script>

<?php
            }
        }
    }
}
    include "footer.php";
    ?>

</div>
</body>
</html>

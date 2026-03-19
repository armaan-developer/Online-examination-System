<?php
session_start();
include("../../config/db.php");

$message="";
if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    if($email == "admin@gmail.com" && $password == "admin123"){

        $_SESSION['admin_email'] = $email;
        header("Location: admin_dashboard.php");
        exit();

    } else {
       $message="<div class='error-msg'>Invalid Admin Credentials</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-center">
<div class="login-box">

<h2>Admin Login</h2>

<?php echo $message; ?>

<form method="post">
<input type="email" name="email" placeholder="Email" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<input type="submit" name="login" value="Login">
</form>

</div>
</div>

</body>
</html>
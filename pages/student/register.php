<?php 
include("../../config/db.php");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email already exists
    $check = pg_query($conn, "select * from students where email='$email'");

    if(pg_num_rows($check) > 0){
        echo "<script>alert('Email already registered');</script>";
    } else {

        $query = "insert into students (name,email,password) 
                  values('$name','$email','$password')";
        
        pg_query($conn, $query);

        echo "<script>alert('Registration Successful'); 
              window.location='student_login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Register</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

 <div class="login-center">
<div class="login-box">
<h2>Student Registration</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="submit" name="register" value="Register">
</form>

<br>
<p>Already have account? <a href="login.php">Login Here</a></p>

</div>
</div>

</body>
</html>
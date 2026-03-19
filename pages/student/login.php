<?php
session_start();
include("../../config/db.php");

$message="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
  $email=$_POST['email'];
  $password=$_POST['password'];
  
  $query="select * from students where email = '$email' ";
  $result=pg_query($conn,$query);
  
  if(pg_num_rows($result)==1){
    $student=pg_fetch_assoc($result);

    if(password_verify($password, $student['password'])){
     $_SESSION['student_id']=$student['id'];
     $_SESSION['student_email']=$student['email'];
     header("Location:dashboard.php");
     exit;
   }
   else{
     $message="<p style='color:red;text-align:center;'>Incorrect Password</p>";
   }
}
   else{
     $message="<p style='color:red;text-align:center;'>Email not registered</p>";
   }
  }
  ?>

<!DOCTYPE html>
  <html>
    <head>
       <title>Student Login</title>
       <meta charset="utf-8">
       <meta name="viewport" content="width=device-width,initial-scale=1">
       <link rel="stylesheet" href="../../assets/css/style.css">  
   </head>
      
     <body>
        <div class="login-center">
         <div class="login-box">

         <h2>Student Login</h2>
          <?php echo $message; ?>
         <form method="POST" >
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <input type=submit name="login" value="Login"> 
     </form>
       <br>
          <p>New User? <a href="register.php">New Registration</a></p>
     </div>
     </div>
     </body>
  </html>

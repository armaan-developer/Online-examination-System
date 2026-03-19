<?php
 include("auth_student.php"); 
 include("../../config/db.php");
?>

<!DOCTYPE html>
  <html>
    <head>
      <title>Student Dashboard</title>
       <link rel="stylesheet" href="../../assets/css/style.css">
       <meta charset="utf-8">
       <meta name="viewport" content="width=device-width,initial-scale=1">
    </head>
    <body>
     <br><br>
      <h2>Welcome Student</h2> 
         <p>You are logged in as <b><?php
             echo $_SESSION['student_email']; ?><b></p>
         
       <hr>
      <a href="view_exams.php">View Available Exams</a><br>
      <a href="view_results.php">View My Results</a><br>
      <a href="logout.php">Logout</a>
     
   </body>
   </html>
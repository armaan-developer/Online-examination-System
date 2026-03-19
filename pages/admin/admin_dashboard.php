<?php
include("auth_admin.php");
?>

<!DOCTYPE html>
 <html>
  <head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
  </head>
   <body>
     <br><br>
      <h2>Welcome Admin</h2> 
         <p>You are logged in as <b><?php
             echo $_SESSION['admin_email']; ?><b></p>
         
       <hr>
       <a href="add_exam.php">Add Exam</a><br>
       <a href="add_question.php">Add Questions</a><br>
       <a href="view_results.php">View Results</a><br>
       <a href="admin_logout.php">Logout</a><br>
 
 </body>
</html>
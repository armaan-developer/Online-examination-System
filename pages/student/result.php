<?php
session_start();

if(!isset($_SESSION['student_email'])){
 header("Location:login.php");
 exit;
}
?>

<!DOCTYPE html>
 <html>
  <head>
    <title>Result</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
  </head>
  <body>
    
    <h2>Exam Result</h2>
    <p>
      Score:<b><?php echo $_SESSION['score']; ?></b>/<b><?php echo $_SESSION['total_questions']; ?></b>
     </p>
                 
    <a href="dashboard.php">Back to Dashboard</a>
  </body>
  </html>
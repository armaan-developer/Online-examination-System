<?php
session_start();
include("../../config/db.php");

if(!isset($_SESSION['student_email'])){
  header("Location:login.php");
  exit;
}

$exam_id=$_SESSION['exam_id'];
$qno=$_SESSION['qno'];

$query="select*from questions where exam_id=$exam_id order by id limit 1 offset $qno";
$result=pg_query($conn,$query);

if(pg_num_rows($result)==0){
  header("Location:submit.php");
  exit;
}

$q=pg_fetch_assoc($result);
?>

<!DOCTYPE html>
  <html>
   <head>
     <title>Exam Questions</title>
     <link rel="stylesheet" href="../../assets/css/style.css">
   </head>
   <body>

     <h3>Question<?php echo $qno+1; ?></h3>
     <p><?php echo $q['question']; ?></p>

   <form method="POST" action="save_answer.php">
     <input type=radio name="answer" value="1" required><?php echo $q['option1']; ?><br>
     <input type=radio name="answer" value="2" required><?php echo $q['option2']; ?><br>
     <input type=radio name="answer" value="3" required><?php echo $q['option3']; ?><br>
     <input type=radio name="answer" value="4" required><?php echo $q['option4']; ?><br>
     <input type="submit" value="Next">
     <input type="reset" value="Refresh">
   </form>
  </body>
  </html>
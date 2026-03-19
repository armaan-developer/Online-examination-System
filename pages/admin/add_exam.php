<?php
include("auth_admin.php");
include("../../config/db.php");

$message="";

if(isset($_POST['add_exam'])){
  $exam_name=$_POST['exam_name'];
  $exam_type=$_POST['exam_type'];
  $time_limit=$_POST['time_limit'];
  
  $total_questions=0;

  $query="insert into exams(exam_name,total_questions,exam_type,time_limit,created_by) values('$exam_name','$total_questions','$exam_type','$time_limit',1)";
  pg_query($conn,$query);
  $message="Exam added successfully";
}
?>

<!DOCTYPE html>
 <html>
  <head>
   <title>Add Exam</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
  </head>
  <body>
     <br><br><br><br><br>
    <h2>Add Exam</h2>
   <p style="color:green;"><?php echo $message; ?></p>
  
   <form method="POST">
     <input type="text" name="exam_name" placeholder="Exam Name" required><br><br>

    <label>Exam Type:</label><br>
     <input type="radio" name="exam_type" value="practice" checked>Practice(Multiple Attempts)<br>
      <input type="radio" name="exam_type" value="strict">Strict(Single Attempt)<br><br>
      
    <label>Time Limit(minutes):</label><br>
     <input type="number" name="time_limit" value="0"><br><br>
     <input type="submit" name="add_exam" value="Add Exam">
    </form>
  </body>
</html>
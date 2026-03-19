<?php 
include("auth_student.php"); 
include("../../config/db.php"); 
?>

<?php

if(!isset($_POST['exam_id']) || ! isset($_POST['answer'])){
  echo"Invalid submission";
  exit();
}

$exam_id=$_POST['exam_id'];
$answers=isset($_POST['answer']) ? $_POST['answer'] : [];
$email=$_SESSION['student_email'];
$stu_q=pg_query($conn,"select id from students where email='$email' ");
$stu=pg_fetch_assoc($stu_q);
$student_id=$stu['id'];
$exam_q=pg_query($conn,"select*from exams where id=$exam_id");
$exam=pg_fetch_assoc($exam_q);

$tq_res=pg_query($conn,"select count(*) from questions where exam_id=$exam_id");
$total_questions=pg_fetch_result($tq_res,0,0);
$score=0;

foreach($answers as $question_id=>$selected_option){
  $q=pg_query($conn,"select correct_option from questions where id=$question_id");
  $row=pg_fetch_assoc($q);

 if($row && $row['correct_option']==$selected_option){
  $score++;
 }
}

pg_query($conn,"insert into results(student_id,exam_id,score,total_questions) values($student_id,$exam_id,$score,$total_questions)");
pg_query($conn,"update exam_attempts set submitted=true where student_email='$email' and exam_id=$exam_id");

unset($_SESSION['exam_id'],$_SESSION['start_time'],$_SESSION['time_limit']);
?>

<!DOCTYPE html>
 <html>
  <head>
   <title>Exam Result</title>
   <link rel="stylesheet" href="../../assets/css/style.css">
  </head>
  <body>
       <br><br>
      <h2>Exam Result</h2>
      <p>
        <b>Score:</b> <?php  echo $score; ?>/<?php echo $total_questions;?>
      </p>

  <?php if($exam['exam_type']=='practice'){ ?>
   <p>You can attempt this exam again for practice.</p>
        
  <?php } else{ ?>
    <p>This exam was allowed only one attempt.</p>
  <?php } ?>

  <a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</body>
</html>
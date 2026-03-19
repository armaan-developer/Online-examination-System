<?php
include("auth_student.php"); 
include("../../config/db.php");
?>

<?php
if(!isset($_POST['exam_id'])){
  header("Location:view_exams.php");
  exit();
}

$exam_id=$_POST['exam_id'];
$email=$_SESSION['student_email'];
$exam_res=pg_query($conn,"select*from exams where id=$exam_id");
$exam=pg_fetch_assoc($exam_res);

if(!$exam){
  header("Location:dashboard.php");
  exit();
}

if($exam['exam_type']=='exam'){
  $chk=pg_query($conn,"select*from exam_attempts where student_email='$email' and exam_id=$exam_id 
                                         and submitted=true");

if(pg_num_rows($chk)>0){
  echo"You have already attempted this exam.";
  exit();
  }
}

pg_query($conn,"insert into exam_attempts(student_email,exam_id,submitted) values('$email','$exam_id',false)");

$_SESSION['exam_id']=$exam_id;
$_SESSION['start_time']=time();

header("Location:attempt_exam.php");
exit();
?>
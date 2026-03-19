<?php
session_start();

if(!isset($_SESSION['student_email'])){
  header("Location:login.php");
  exit;
}

  $answer=$_POST['answer'];
  $exam_id=$_SESSION['exam_id'];
  $qno=$_SESSION['qno'];

  include("../../config/db.php");
  
  $query="select id from questions where exam_id=$exam_id order by id limit 1 offset $qno";
  $result=pg_query($conn,$query);
  $q=pg_fetch_assoc($result);

  $_SESSION['answers'][$q['id']]=$answer;
  $_SESSION['qno']++;

header("Location:question.php");
exit;

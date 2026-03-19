<?php 
include("auth_student.php");
include("../../config/db.php"); 
?>

<?php
if(!isset($_SESSION['exam_id'])){
  header("Location:dashboard.php");
  exit();
}

$exam_id=$_SESSION['exam_id'];
$exam_q=pg_query($conn,"select*from exams where id=$exam_id");
$exam=pg_fetch_assoc($exam_q);

if(!$exam){
 echo"Invalid exam.";
 exit();
}

if($exam['exam_type']=='practice'){
  $totalSeconds = 10 * 60;
} else {
  $totalSeconds = (int)$exam['time_limit'] * 60;
}

if(!isset($_SESSION['exam_end_time'])){
    $_SESSION['exam_end_time'] = time() + $totalSeconds;
}

$timeLeft = $_SESSION['exam_end_time'] - time();

if($timeLeft <= 0){
    echo "Time is up!";
    exit();
}
?>

<!DOCTYPE html>
 <html>
  <head>
   <title>Start Exam</title>
    <link rel="stylesheet" href="../../assets/css/style.css">

    <script>
      let timeLeft=<?php echo $timeLeft; ?>;
     
      function startTimer(){

          let timer=document.getElementById("timer");
          let countdown=setInterval(function(){
          let m=Math.floor(timeLeft/60);
          let s=timeLeft%60;

          if(s<10)  s="0" + s;
         
         timer.innerHTML="Time Left : "+ m + ":" + s;
         timeLeft--;
         
         if(timeLeft<0){
            clearInterval(countdown);
            alert("Time is up! Exam will be submitted.");
             
            document.getElementById("examForm").submit();
         }
      },1000);
   }
  </script>
 </head>
   <body onload="startTimer()">

<div class="exam-container">

    <h2>Exam Started</h2>
    <div class="timer" id="timer"></div>

    <form method="POST" action="submit.php" id="examForm">

        <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">

        <?php
        $q_res=pg_query($conn,"select*from questions where exam_id=$exam_id order by id");
        $qno=1;

        while($row=pg_fetch_assoc($q_res)){
        ?>

        <div class="question-box">

            <p>
              <b><?php echo $qno++; ?>. <?php echo $row['question']; ?></b>
            </p>

            <label><input type="radio" name="answer[<?php echo $row['id'];?>]" value="1" required> <?php echo $row['option1']; ?></label><br>
            <label><input type="radio" name="answer[<?php echo $row['id'];?>]" value="2"> <?php echo $row['option2']; ?></label><br>
            <label><input type="radio" name="answer[<?php echo $row['id'];?>]" value="3"> <?php echo $row['option3']; ?></label><br>
            <label><input type="radio" name="answer[<?php echo $row['id'];?>]" value="4"> <?php echo $row['option4']; ?></label>

        </div>

        <?php } ?>

        <input type="submit" value="Submit Exam">

    </form>

</div>

</body>
</html>
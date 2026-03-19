<?php
 include("auth_student.php"); 
 include("../../config/db.php"); 
?>

<?php
if(!isset($_SESSION['student_email'])){
  header("Location:login.php");
  exit();
}

$email=$_SESSION['student_email'];

$q="select r.score,r.total_questions,r.exam_date,e.exam_name from results r join exams e on r.exam_id=e.id 
         join students s on r.student_id=s.id where s.email='$email' order by r.exam_date desc";

$result=pg_query($conn,$q);
?>

<!DOCTYPE html>
 <html>
  <head>
   <title>My Results</title>
   <link rel="stylesheet" href="../../assets/css/style.css">
  </head>
  <body>
    
     <h2>My Exam Results</h2>
     <table border="1" cellpadding="8" align=center>
       <tr>
         <th>Exam name</th>
         <th>Score</th>
         <th>Total</th>
         <th>Date</th>
       </tr>
    
   <?php
   if(pg_num_rows($result)>0){
      while($row=pg_fetch_assoc($result)){
          echo"<tr>
                      <td>{$row['exam_name']}</td>
                      <td>{$row['score']}</td>
                      <td>{$row['total_questions']}</td>
                      <td>{$row['exam_date']}</td>
                     </tr>";
               }
       }
        else{
            echo"<tr><td colspan='4'>No attempts found</td></tr>";
        }
      ?>
    
     </table>
     <br>
     <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
    </body>
  </html>
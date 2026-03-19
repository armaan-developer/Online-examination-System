<?php
include("auth_admin.php");
include("../../config/db.php");
?>

<!DOCTYPE html>
 <html>
  <head>
   <title>Add Questions</title>
    <br><br>
    <link rel="stylesheet" href="../../assets/css/style.css">
   <script>
     function validateQuestion(){
         let fields=["question","option1","option2","option3","option4"];
           for(let f of fields){
             if(document.getElementById(f).value===" "){
                alert("All fields are required");
                return false;
              }
           }

          if(!document.querySelector('input[name="correct_option"]:checked')){
            alert("Please select correct option");
            return false;
          }
        return true;
      }
    </script>
  </head>

<body>
 <h2>Add Question</h2>

  <form method="POST" onsubmit="return validateQuestion()">
   
     <select name="exam_id" required>
       <option value="">Select Exam</option>
         
          <?php
            $exams=pg_query($conn,"select*from exams");
              while($exam=pg_fetch_assoc($exams)){
                echo"<option value='{$exam['id']}'>{$exam['exam_name']}</option>";
              }
            ?>
          </select><br><br>

    <textarea id="question" name="question" placeholder="Enter question" required></textarea><br><br>
     <input type="text" id="option1" name="option1" placeholder="Option A" required><br><br>
     <input type="text" id="option2" name="option2" placeholder="Option B" required><br><br>
     <input type="text" id="option3" name="option3" placeholder="Option C" required><br><br>
     <input type="text" id="option4" name="option4" placeholder="Option D" required><br><br> 
  
     Correct Answer:<br>
     <input type="radio" name="correct_option" value="1">A
     <input type="radio" name="correct_option" value="2">B
     <input type="radio" name="correct_option" value="3">C
     <input type="radio" name="correct_option" value="4">D<br><br>

     <input type="submit" name="add_question" value="Add Question">
     <input type="reset" name="remove question" value="Clear">

    </form>

<?php
if(isset($_POST['add_question'])){

  $exam_id = $_POST['exam_id'];
  $question = $_POST['question'];
  $option1 = $_POST['option1'];
  $option2 = $_POST['option2'];
  $option3 = $_POST['option3'];
  $option4 = $_POST['option4'];
  $correct_option = $_POST['correct_option'];

  $query = "insert into questions
  (exam_id,question,option1,option2,option3,option4,correct_option)
  values
  ('$exam_id','$question','$option1','$option2','$option3','$option4','$correct_option')";

  pg_query($conn,$query);

  echo "<p style='color:green;'>Question added successfully</p>";
}
?>

</body>
</html>















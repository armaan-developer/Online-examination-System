<?php 
include("auth_student.php"); 
include("../../config/db.php"); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Exams</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
 
 <br><br>
<h2>Available Exams</h2>

<form method="POST" action="start_exam.php">

<?php
$res = pg_query($conn, "select*from exams order by id");

while($row = pg_fetch_assoc($res)){
?>
<div class="exam-card">

    <input type="radio" name="exam_id" value="<?php echo $row['id']; ?>" required>

    <div>
        <h3><?php echo $row['exam_name']; ?></h3>

        <p><strong>Exam Type:</strong> <?php echo ucfirst($row['exam_type']); ?></p>

        <p><strong>Time:</strong>
            <?php 
                if($row['exam_type']=='practice'){
                    echo "10 minutes";
                } else {
                    echo $row['time_limit']." minutes";
                }
            ?>
        </p>
    </div>

</div>
<?php
}
?>

<input type="submit" value="Start Exam">
</form>
<br>
<a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</body>
</html>
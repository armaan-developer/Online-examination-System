<?php
include("auth_admin.php");
include("../../config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Student Results</title>
     <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<h2>Exam Results (All Students)</h2>

<table border="1" cellpadding="8" align=center>
    <tr>
        <th>Student Email</th>
        <th>Exam Name</th>
        <th>Score</th>
        <th>Total</th>
        <th>Date</th>
    </tr>

<?php
$q = "
SELECT 
    s.email,
    e.exam_name,
    r.score,
    r.total_questions,
    r.exam_date
FROM results r
JOIN students s ON r.student_id = s.id
JOIN exams e ON r.exam_id = e.id
ORDER BY r.exam_date DESC
";

$res = pg_query($conn, $q);

if (pg_num_rows($res) > 0) {
    while ($row = pg_fetch_assoc($res)) {
        echo "
        <tr>
            <td>{$row['email']}</td>
            <td>{$row['exam_name']}</td>
            <td>{$row['score']}</td>
            <td>{$row['total_questions']}</td>
            <td>{$row['exam_date']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No results found</td></tr>";
}
?>

</table>

<br>
<a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>

</body>
</html>
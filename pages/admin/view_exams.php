<?php
include("auth_admin.php");
include("../../config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Exams</title>
   <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<h2>All Exams</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Exam Name</th>
        <th>Type</th>
        <th>Time</th>
        <th>Actions</th>
    </tr>

<?php
$res = pg_query($conn, "SELECT * FROM exams ORDER BY id");

if (pg_num_rows($res) > 0) {
    while ($row = pg_fetch_assoc($res)) {
        echo "
        <tr>
            <td>{$row['id']}</td>
            <td>{$row['exam_name']}</td>
            <td>" . ucfirst($row['exam_type']) . "</td>
            <td>" .
                ($row['exam_type'] == 'practice'
                    ? '10 minutes'
                    : $row['time_limit'] . ' minutes') .
            "</td>
            <td>
                <a href='add_question.php?exam_id={$row['id']}'>Add Questions</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No exams found</td></tr>";
}
?>

</table>

<br>
<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
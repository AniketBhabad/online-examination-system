<?php
include("db.php");

$query = "
SELECT 
    student.name,
    exam.exam_name,
    results.score,
    results.date
FROM results
JOIN student ON results.student_id = student.id
JOIN exam ON results.exam_id = exam.id
ORDER BY results.date DESC
";

$q = mysqli_query($conn, $query);
?>

<h2>Exam Reports</h2>

<table border="1" width="100%" cellpadding="10" 
       style="border-collapse:collapse; background:white; font-family:Arial;">
<tr>
    <th>Name</th>
    <th>Exam</th>
    <th>Score</th>
    <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($q)){ ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['exam_name']; ?></td>
    <td><?php echo $row['score']; ?></td>
    <td><?php echo $row['date']; ?></td>
</tr>
<?php } ?>

</table>
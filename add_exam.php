<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
}

if(isset($_POST['submit'])){
    $exam_name = $_POST['exam_name'];
    mysqli_query($conn,"INSERT INTO exam(exam_name) VALUES('$exam_name')");
    echo "<script>alert('Exam Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Exam</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Add Exam</h2>
<form method="post">
<input type="text" name="exam_name" placeholder="Exam Name" required>
<button name="submit">Add Exam</button>
</form>
</div>

</body>
</html>
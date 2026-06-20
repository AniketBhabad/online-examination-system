<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$exam_id = $_POST['exam_id'];

// ANSWERS FROM POST (correct)
$answers = isset($_POST['answer']) ? $_POST['answer'] : [];

$score = 0;

foreach($answers as $question_id => $selected){
    $q = mysqli_query($conn, "SELECT answer FROM questions WHERE id='$question_id'");
    $correct = mysqli_fetch_assoc($q)['answer'];

    if($selected == $correct){
        $score++;
    }
}

// SAVE IN DATABASE
mysqli_query($conn,
    "INSERT INTO results(student_id, exam_id, score)
     VALUES('$student_id', '$exam_id', '$score')"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Score</title>
<style>
body { font-family: Arial; background:#eef2f3; text-align:center; padding:30px; }
.box { background:white; padding:25px; border-radius:10px; width:350px; margin:auto;
       box-shadow:0 0 10px #bbb; }
h2 { color:#28a745; }
</style>
</head>
<body>
<div class="box">
    <h2>Exam Completed!</h2>
    <p style="font-size:22px;">Your Score: <b><?= $score ?></b></p>
</div>
</body>
</html>
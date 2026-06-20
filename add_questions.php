<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_POST['submit']))
{
    $exam_id = $_POST['exam_id'];
    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $answer  = strtoupper($_POST['answer']); // A/B/C/D

    // ✅ Convert A/B/C/D into actual text
    if($answer == "A") $answer = $option1;
    if($answer == "B") $answer = $option2;
    if($answer == "C") $answer = $option3;
    if($answer == "D") $answer = $option4;

    $query = "INSERT INTO questions (exam_id, question, option1, option2, option3, option4, answer)
    VALUES ('$exam_id','$question','$option1','$option2','$option3','$option4','$answer')";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Question Added Successfully');</script>";
    } else {
        echo "MySQL ERROR → " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Add Question</h2>

<form method="post">

<label>Select Exam:</label>
<select name="exam_id" required>
<option value="">Select Exam</option>

<?php
$exam = mysqli_query($conn,"SELECT * FROM exam");
while($row = mysqli_fetch_assoc($exam)){
?>
<option value="<?php echo $row['id']; ?>">
<?php echo $row['exam_name']; ?>
</option>
<?php } ?>

</select>

<input type="text" name="question" placeholder="Enter Question" required>
<input type="text" name="option1" placeholder="Option 1" required>
<input type="text" name="option2" placeholder="Option 2" required>
<input type="text" name="option3" placeholder="Option 3" required>
<input type="text" name="option4" placeholder="Option 4" required>

<label>Correct Answer (A/B/C/D):</label>
<input type="text" name="answer" placeholder="Enter A or B or C or D" required>

<button type="submit" name="submit">Add Question</button>

</form>
</div>

</body>
</html>
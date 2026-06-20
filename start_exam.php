<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

// STEP 1 → exam_id GET se aata hai (URL se)
$exam_id = isset($_GET['exam_id']) ? $_GET['exam_id'] : null;

// Agar exam_id nahi mila → error
if(!$exam_id){
    die("Error: exam_id is missing in URL");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Start Exam</title>
<link rel="stylesheet" href="style.css">

<script>
let timeLeft = 300; // 5 minute test demo

function startTimer() {
    let timer = document.getElementById("timer");

    let countdown = setInterval(function() {

        let minutes = Math.floor(timeLeft / 300);
        let seconds = timeLeft % 300;

        timer.innerHTML = minutes + ":" + (seconds < 10 ? "0" : "") + seconds;

        timeLeft--;

        if (timeLeft < 0) {
            clearInterval(countdown);
            alert("Time Over! Exam Submitted.");
            document.getElementById("examForm").submit();
        }

    }, 1000);
}

window.onload = startTimer;
</script>

</head>

<body>

<form method="post" action="submit_exam.php" id="examForm">

<!-- hidden exam id (ye submit ke time POST se jayega) -->
<input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">

<div class="question-box">

<div style="text-align:right; font-weight:bold; color:red;">
Time Left: <span id="timer">1:00</span>
</div>

<h2>Exam Questions</h2>

<?php
// STEP 2 → Questions fetch
$sql = "SELECT * FROM questions WHERE exam_id = '$exam_id'";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("MySQL ERROR → " . mysqli_error($conn));
}

if(mysqli_num_rows($result) == 0){
    echo "<p>No questions found for this exam.</p>";
}

while($row = mysqli_fetch_assoc($result)){
?>

<p><b><?php echo $row['question']; ?></b></p>

<label><input type="radio" name="answer[<?php echo $row['id']; ?>]" value="A"> <?php echo $row['option1']; ?></label><br>
<label><input type="radio" name="answer[<?php echo $row['id']; ?>]" value="B"> <?php echo $row['option2']; ?></label><br>
<label><input type="radio" name="answer[<?php echo $row['id']; ?>]" value="C"> <?php echo $row['option3']; ?></label><br>
<label><input type="radio" name="answer[<?php echo $row['id']; ?>]" value="D"> <?php echo $row['option4']; ?></label><br><br>

<?php } ?>

<button type="submit">Submit Exam</button>

</div>
</form>

</body>
</html>
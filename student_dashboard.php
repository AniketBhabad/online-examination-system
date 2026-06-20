<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$student_id = $_SESSION['student_id'];
$result = mysqli_query($conn,"SELECT * FROM exam");

while($row = mysqli_fetch_assoc($result)){

    $exam_id = $row['id'];

    $check = mysqli_query($conn,
    "SELECT * FROM results WHERE student_id='$student_id' AND exam_id='$exam_id'");

    $attempted = mysqli_num_rows($check);
?>
    <div class="card">
        <h3><?php echo $row['exam_name']; ?></h3>

        <?php if($attempted > 0){ ?>
            <p style="color:red;">Already Attempted</p>
        <?php } else { ?>
            
            <!-- FIXED: GET method -->
            <form method="GET" action="start_exam.php">
                <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                <button type="submit">Start Exam</button>
            </form>

        <?php } ?>

    </div>
<?php } ?>

<div class="card">
<button onclick="window.location.href='logout.php'">Logout</button>
</div>

</body>
</html>
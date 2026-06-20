<?php
include("db.php");

// Total Exams
$q1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM exam");
$total_exams = mysqli_fetch_assoc($q1)['total'];

// Total Questions
$q2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM questions");
$total_questions = mysqli_fetch_assoc($q2)['total'];

// Total Students
$q3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM student");
$total_students = mysqli_fetch_assoc($q3)['total'];
?>

<style>
.cards {
    display: flex;
    gap: 20px;
    margin-top: 20px;
}

.card-box {
    width: 280px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    cursor: pointer;
    transition: 0.3s;
}

.card-box:hover {
    transform: scale(1.05);
}

.circle {
    width: 120px;
    height: 120px;
    background: #0fb9b1;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 35px;
    margin: auto;
}
</style>

<h2>Dashboard Overview</h2>

<div class="cards">

    <div class="card-box" onclick="window.location.href='manage_exam.php'">
        <div class="circle"><?php echo $total_exams; ?></div>
        <h3>Total Exams</h3>
    </div>

    <div class="card-box" onclick="window.location.href='add_questions.php'">
        <div class="circle"><?php echo $total_questions; ?></div>
        <h3>Total Questions</h3>
    </div>

    <div class="card-box" onclick="window.location.href='admin_results.php'">
        <div class="circle"><?php echo $total_students; ?></div>
        <h3>Total Students</h3>
    </div>

</div>
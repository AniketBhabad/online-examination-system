<?php
include("db.php");

// ADD EXAM
if(isset($_POST['add_exam']))
{
$exam_name = $_POST['exam_name'];

mysqli_query($conn,"INSERT INTO exam (exam_name,total_questions) VALUES ('$exam_name','0')");
}

// DELETE EXAM
if(isset($_GET['delete']))
{
$id = $_GET['delete'];

mysqli_query($conn,"DELETE FROM exam WHERE id='$id'");
}

// FETCH EXAMS
$result = mysqli_query($conn,"SELECT * FROM exam");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Exams</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
margin:0;
padding:0;
}

.container{
width:80%;
margin:auto;
margin-top:40px;
background:white;
padding:20px;
box-shadow:0 0 10px gray;
}

h2{
text-align:center;
}

input{
padding:8px;
width:250px;
}

button{
padding:8px 15px;
background:#28a745;
color:white;
border:none;
}

table{
width:100%;
margin-top:20px;
border-collapse:collapse;
}

table,th,td{
border:1px solid #ccc;
}

th{
background:#333;
color:white;
padding:10px;
}

td{
padding:10px;
text-align:center;
}

.delete{
background:red;
color:white;
padding:5px 10px;
text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h2>Add Exam</h2>

<form method="post">

<input type="text" name="exam_name" placeholder="Enter Exam Name" required>

<button type="submit" name="add_exam">Add Exam</button>

</form>

<h2>All Exams</h2>

<table>

<tr>
<th>ID</th>
<th>Exam Name</th>
<th>Action</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['exam_name']; ?></td>

<td>
<a class="delete" href="manage_exam.php?delete=<?php echo $row['id']; ?>">
Delete
</a>
</td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>
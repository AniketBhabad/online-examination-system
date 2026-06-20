<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body{
    margin:0;
    font-family:Arial;
    display:flex;
}
.sidebar{
    width:230px;
    background:#1e272e;
    height:100vh;
    color:white;
}

/* 🟩 Green background + 🔴 Red text */
.sidebar h2{
    text-align:center;
    padding:20px 0;
    margin:0;
    background:#2ecc71;   /* green */
    color:#ff3333;        /* red */
    font-weight:bold;
}

.sidebar button{
    width:100%;
    padding:15px;
    border:none;
    background:none;
    color:white;
    text-align:left;
    cursor:pointer;
}
.sidebar button:hover{
    background:#485460;
}
.main{
    flex:1;
    padding:20px;
    background:#f1f2f6;
}
.card{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 3px 8px rgba(0,0,0,0.2);
}
</style>

<script>
function loadPage(page){
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function(){
        document.getElementById("content").innerHTML = this.responseText;
    }
    xhttp.open("GET", page, true);
    xhttp.send();
}
</script>

</head>

<body>

<div class="sidebar">
<h2>Admin Panel</h2>

<button onclick="loadPage('dashboard_home.php')">Dashboard</button>
<button onclick="loadPage('manage_exam.php')">Manage Exams</button>
<button onclick="loadPage('add_questions.php')">Add Questions</button>
<button onclick="loadPage('admin_results.php')">Exam Reports</button>
<button onclick="window.location.href='admin_logout.php'">Logout</button>

</div>

<div class="main">
<div id="content">
<h3>Welcome Admin 👋</h3>
<p>Select option from sidebar.</p>
</div>
</div>

</body>
</html>
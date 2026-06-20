<?php
session_start();
include("db.php");

if(isset($_POST['login'])){
    $username = $_POST['email'];   // input field ka name email hi rehne de
    $password = $_POST['password'];

    $q = mysqli_query($conn,
    "SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($q) > 0){
        $row = mysqli_fetch_assoc($q);
        $_SESSION['admin_id'] = $row['id'];
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Admin Login</h2>
<form method="post">
<input type="text" name="email" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
</div>

</body>
</html>
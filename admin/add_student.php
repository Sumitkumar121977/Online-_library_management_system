<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_POST['add'])){
    mysqli_query($conn,"INSERT INTO student(fullname,roll_no,email,username,phone_no,password)
    VALUES('$_POST[fullname]','$_POST[roll_no]','$_POST[email]','$_POST[username]','$_POST[phone_no]','$_POST[password]')");

    header("Location: students.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Add Student</h3>

<form method="post">

<input class="form-control mb-2" name="fullname" placeholder="Full Name" required>
<input class="form-control mb-2" name="roll_no" placeholder="Roll No" required>
<input class="form-control mb-2" name="email" placeholder="Email">
<input class="form-control mb-2" name="username" placeholder="Username">
<input class="form-control mb-2" name="phone_no" placeholder="Phone">
<input class="form-control mb-2" name="password" placeholder="Password">

<button class="btn btn-success" name="add">Add</button>

</form>

</body>
</html>
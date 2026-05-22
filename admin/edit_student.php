<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];

$res = mysqli_query($conn,"SELECT * FROM student WHERE id='$id'");
$row = mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE student SET 
    fullname='$_POST[fullname]',
    roll_no='$_POST[roll_no]',
    email='$_POST[email]',
    username='$_POST[username]',
    phone_no='$_POST[phone_no]'
    WHERE id='$id'");

    header("Location: students.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Edit Student</h3>

<form method="post">

<input class="form-control mb-2" name="fullname" value="<?php echo $row['fullname']; ?>">
<input class="form-control mb-2" name="roll_no" value="<?php echo $row['roll_no']; ?>">
<input class="form-control mb-2" name="email" value="<?php echo $row['email']; ?>">
<input class="form-control mb-2" name="username" value="<?php echo $row['username']; ?>">
<input class="form-control mb-2" name="phone_no" value="<?php echo $row['phone_no']; ?>">

<button class="btn btn-primary" name="update">Update</button>

</form>

</body>
</html>
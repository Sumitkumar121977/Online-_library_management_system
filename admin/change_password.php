<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

$username = $_SESSION['admin_login'];
$msg = "";

if(isset($_POST['update']))
{
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];

    // GET CURRENT PASSWORD
    $res = mysqli_query($conn,"SELECT password FROM admin WHERE username='$username'");
    $row = mysqli_fetch_assoc($res);

    if($old == $row['password'])
    {
        mysqli_query($conn,"UPDATE admin SET password='$new' WHERE username='$username'");
        $msg = "Password Updated Successfully!";
    }
    else{
        $msg = "Wrong Old Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background: linear-gradient(135deg,#141e30,#243b55);
}
.box{
  max-width:400px;
  margin:80px auto;
  background:white;
  padding:30px;
  border-radius:10px;
}
</style>

</head>

<body>

<div class="box">
<h3 class="text-center">Change Password</h3>

<?php if($msg!=""){ ?>
<div class="alert alert-info"><?php echo $msg; ?></div>
<?php } ?>

<form method="post">

<input type="password" name="old_password" class="form-control mb-3" placeholder="Old Password" required>

<input type="password" name="new_password" class="form-control mb-3" placeholder="New Password" required>

<button class="btn btn-primary w-100" name="update">Update Password</button>

</form>

</div>

</body>
</html>
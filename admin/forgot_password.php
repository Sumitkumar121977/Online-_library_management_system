<?php
include("../connection.php");

$msg = "";

if(isset($_POST['reset']))
{
    $username = $_POST['username'];
    $new_password = $_POST['new_password'];

    if(empty($username) || empty($new_password)){
        $msg = "All fields required!";
    } else {

        // CHECK USER
        $sql = "SELECT * FROM admin WHERE username=?";
        $stmt = mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,"s",$username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result) > 0){

            // UPDATE PASSWORD
            $sql2 = "UPDATE admin SET password=? WHERE username=?";
            $stmt2 = mysqli_prepare($conn,$sql2);
            mysqli_stmt_bind_param($stmt2,"ss",$new_password,$username);
            mysqli_stmt_execute($stmt2);

            $msg = "Password Reset Successfully!";
        }
        else{
            $msg = "User not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background: linear-gradient(135deg,#42275a,#734b6d);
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
<h3 class="text-center">Forgot Password</h3>

<?php if($msg!=""){ ?>
<div class="alert alert-info text-center"><?php echo $msg; ?></div>
<?php } ?>

<form method="post">

<input type="text" name="username" class="form-control mb-3" placeholder="Enter Username" required>

<input type="password" name="new_password" class="form-control mb-3" placeholder="New Password" required>

<button class="btn btn-success w-100" name="reset">Reset Password</button>

</form>

<div class="text-center mt-3">
<a href="admin_login.php">Back to Login</a>
</div>

</div>

</body>
</html>
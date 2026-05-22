<?php
include("../connection.php");

if(isset($_POST['submit']))
{
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);

    if(empty($username) || empty($password) || empty($confirm)){
        echo "<script>alert('All fields are required');</script>";
    }
    elseif($password !== $confirm){
        echo "<script>alert('Passwords do not match');</script>";
    }
    else
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $res = mysqli_query($conn,"SELECT * FROM student WHERE username='$username'");

        if(mysqli_num_rows($res) == 1)
        {
            mysqli_query($conn,"UPDATE student 
            SET password='$hash' WHERE username='$username'");

            echo "<script>
            alert('Password Updated Successfully');
            window.location='student_login.php';
            </script>";
            exit();
        }
        else
        {
            echo "<script>alert('User not found');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  margin:0;
  padding:0;
}

/* Background */
.bg{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
  url("1.webp") no-repeat center center;
  background-size:cover;
}

/* Card */
.box{
  background:rgba(0,0,0,0.85);
  padding:35px;
  border-radius:15px;
  color:white;
  width:100%;
  max-width:400px;
  box-shadow:0 0 25px black;
}

/* Button hover */
.btn:hover{
  transform:scale(1.05);
  transition:0.3s;
}
</style>

</head>

<body>

<div class="bg">

<div class="box">

<h3 class="text-center mb-3">🔐 Reset Password</h3>

<form method="post">

<!-- Username -->
<input class="form-control mb-3"
       type="text"
       name="username"
       placeholder="Enter Username"
       required>

<!-- Password -->
<div class="input-group mb-3">
  <input id="password" class="form-control"
         type="password" name="password"
         placeholder="New Password" required>

  <span class="input-group-text" onclick="togglePassword('password','eye1')" style="cursor:pointer;">
    <i id="eye1" class="bi bi-eye"></i>
  </span>
</div>

<!-- Confirm Password -->
<div class="input-group mb-3">
  <input id="confirm" class="form-control"
         type="password" name="confirm_password"
         placeholder="Confirm Password" required>

  <span class="input-group-text" onclick="togglePassword('confirm','eye2')" style="cursor:pointer;">
    <i id="eye2" class="bi bi-eye"></i>
  </span>
</div>

<div class="d-grid">
  <button class="btn btn-primary" name="submit">
    Update Password
  </button>
</div>

</form>

<div class="text-center mt-3">
  <a href="student_login.php" class="text-info">⬅ Back to Login</a>
</div>

</div>

</div>

<script>
function togglePassword(fieldId, iconId) {
  var field = document.getElementById(fieldId);
  var icon = document.getElementById(iconId);

  if (field.type === "password") {
    field.type = "text";
    icon.classList.replace("bi-eye","bi-eye-slash");
  } else {
    field.type = "password";
    icon.classList.replace("bi-eye-slash","bi-eye");
  }
}
</script>

</body>
</html>
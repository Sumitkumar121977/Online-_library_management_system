<?php
session_start();
include("../connection.php");

// ✅ Already login → dashboard
if(isset($_SESSION['student_username'])){
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  margin:0;
  padding:0;
}

/* Background */
.bg-login{
  min-height:100vh;
  background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
  url("1.webp") no-repeat center center;
  background-size:cover;
  display:flex;
  justify-content:center;
  align-items:center;
}

/* Login Box */
.login-box{
  background:rgba(0,0,0,0.8);
  padding:40px;
  border-radius:15px;
  color:white;
  width:100%;
  max-width:400px;
  box-shadow:0 0 25px black;
}

/* Button Hover */
.btn:hover{
  transform:scale(1.05);
  transition:0.3s;
}
</style>

</head>

<body>

<div class="bg-login">

<div class="login-box">

<h3 class="text-center">📚 Library System</h3>
<h5 class="text-center mb-4">Student Login</h5>

<form method="post">

<!-- Username -->
<input class="form-control mb-3" 
       type="text" 
       name="username" 
       placeholder="Username" 
       required>

<!-- Password -->
<div class="input-group mb-3">

  <input id="password"
         class="form-control"
         type="password"
         name="password"
         placeholder="Password"
         required>

  <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
    <i id="eyeIcon" class="bi bi-eye"></i>
  </span>

</div>

<!-- Button -->
<div class="d-grid">
  <button type="submit" name="submit" class="btn btn-primary">
    <i class="bi bi-box-arrow-in-right"></i> Login
  </button>
</div>

</form>

<!-- Links -->
<div class="mt-3 text-center">
  New user? <a href="registration.php" class="text-info">Register</a>
</div>
<div class="text-center mt-2">
  <a href="forgot_password.php" class="text-warning">Forgot Password?</a>
</div>

</div>

</div>

<!-- JS -->
<script>
function togglePassword() {
  var passwordField = document.getElementById("password");
  var eyeIcon = document.getElementById("eyeIcon");

  if (passwordField.type === "password") {
    passwordField.type = "text";
    eyeIcon.classList.replace("bi-eye","bi-eye-slash");
  } else {
    passwordField.type = "password";
    eyeIcon.classList.replace("bi-eye-slash","bi-eye");
  }
}
</script>

<?php

// ✅ LOGIN LOGIC
if(isset($_POST['submit']))
{
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $res = mysqli_query($conn,"SELECT * FROM student 
    WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($res) == 1)
    {
        $_SESSION['student_username'] = $username;

        echo "<script>
        alert('Login Successful');
        window.location='dashboard.php';
        </script>";
    }
    else
    {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>

</body>
</html>
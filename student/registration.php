<?php
include("../connection.php");
include("../navbar.php");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
body{
  margin:0;
  padding:0;
}
.bg-register{
  min-height:100vh;
  background:url("7.webp") no-repeat center center;
  background-size:cover;
  display:flex;
  flex-direction:column;
}
.register-box{
  background:rgba(0,0,0,0.7);
  padding:40px;
  border-radius:12px;
  color:white;
  box-shadow:0 0 20px black;
  backdrop-filter:blur(5px);
}
</style>

</head>

<body>

<div class="bg-register">

<section class="container flex-grow-1 d-flex justify-content-center align-items-center">

<div class="col-md-5 register-box">

<h3 class="text-center">Library Management System</h3>
<h5 class="text-center mb-4">Student Registration Form</h5>

<form method="post" autocomplete="off">

<input class="form-control mb-3" type="text" name="fullname" placeholder="Full Name" required>
<input class="form-control mb-3" type="text" name="roll" placeholder="Roll No." required>
<input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-3" type="text" name="username" placeholder="Username" required>
<input class="form-control mb-3" type="tel" name="phone" placeholder="Phone No." required>

<div class="input-group mb-3">
<input id="password" class="form-control" type="password" name="password" placeholder="Password" required>
<span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
<i id="eyeIcon1" class="bi bi-eye"></i>
</span>
</div>

<div class="input-group mb-3">
<input id="confirmPassword" class="form-control" type="password" name="confirm_password" placeholder="Confirm Password" required>
<span class="input-group-text" onclick="toggleConfirmPassword()" style="cursor:pointer;">
<i id="eyeIcon2" class="bi bi-eye"></i>
</span>
</div>

<div class="d-grid">
<button type="submit" name="submit" class="btn btn-warning text-dark">
<i class="bi bi-person-check"></i> Register
</button>
</div>

</form>

<div class="mt-3 text-center">
Already have an account?
<a href="student_login.php" class="text-info">Login</a>
</div>

</div>
</section>
</div>

<!-- Password Toggle Script -->
<script>
function togglePassword(){
  var field=document.getElementById("password");
  var icon=document.getElementById("eyeIcon1");
  if(field.type==="password"){
    field.type="text";
    icon.classList.replace("bi-eye","bi-eye-slash");
  }else{
    field.type="password";
    icon.classList.replace("bi-eye-slash","bi-eye");
  }
}

function toggleConfirmPassword(){
  var field=document.getElementById("confirmPassword");
  var icon=document.getElementById("eyeIcon2");
  if(field.type==="password"){
    field.type="text";
    icon.classList.replace("bi-eye","bi-eye-slash");
  }else{
    field.type="password";
    icon.classList.replace("bi-eye-slash","bi-eye");
  }
}
</script>

<?php

if(isset($_POST['submit']))
{
  $fullname = $_POST['fullname'];
  $roll     = $_POST['roll'];
  $email    = $_POST['email'];
  $username = $_POST['username'];
  $phone    = $_POST['phone'];
  $password = $_POST['password'];
  $confirm  = $_POST['confirm_password'];

  // Password match check
  if($password !== $confirm)
  {
    echo "<script>alert('Password Not Matched');</script>";
  }
  else
  {
    // Check if username exists
    $stmt = mysqli_prepare($conn, "SELECT id FROM student WHERE username=?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0)
    {
      echo "<script>alert('Username already exists');</script>";
    }
    else
    {
      // Insert user (plain password)
      $stmt2 = mysqli_prepare($conn, "INSERT INTO student 
      (fullname, roll_no, email, username, phone_no, password) 
      VALUES (?, ?, ?, ?, ?, ?)");

      mysqli_stmt_bind_param($stmt2, "ssssss",
        $fullname, $roll, $email, $username, $phone, $password);

      if(mysqli_stmt_execute($stmt2))
        echo "<script>alert('Registration Successful');</script>";
      else
        echo "<script>alert('Registration Failed');</script>";
    }
  }
}
?>

</body>
</html>
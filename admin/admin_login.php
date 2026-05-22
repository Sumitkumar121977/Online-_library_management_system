<?php
session_start();
include("../connection.php");

$error = "";

if(isset($_POST['submit']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) || empty($password)){
        $error = "All fields are required!";
    } else {

        // SECURE QUERY
        $sql = "SELECT * FROM admin WHERE username=?";
        $stmt = mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,"s",$username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if($result && mysqli_num_rows($result)==1){
            $row = mysqli_fetch_assoc($result);

            if($password == $row['password']){
                session_regenerate_id(true);

                // ✅ FINAL FIX (IMPORTANT)
                $_SESSION['admin_username'] = $row['username'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Wrong Password!";
            }

        } else {
            $error = "User not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  margin:0;
  padding:0;
}

.bg-login{
  min-height:100vh;
  background:url("background1.jpg") no-repeat center center;
  background-size:cover;
  display:flex;
  justify-content:center;
  align-items:center;
}

.login-box{
  background:rgba(0,0,0,0.7);
  padding:40px;
  border-radius:15px;
  color:white;
  width:100%;
  max-width:400px;
  box-shadow:0 0 20px black;
  backdrop-filter:blur(6px);
}

.btn:hover{
  transform:scale(1.05);
}
</style>

</head>

<body>

<div class="bg-login">
<div class="login-box">

<h3 class="text-center">Admin Panel</h3>
<h5 class="text-center mb-4">Login</h5>

<?php if(!empty($error)){ ?>
<div class="alert alert-danger text-center">
  <?php echo $error; ?>
</div>
<?php } ?>

<form method="post">

<input class="form-control mb-3" type="text" name="username" placeholder="Username" required>

<div class="input-group mb-3">
<input id="password" class="form-control" type="password" name="password" placeholder="Password" required>

<span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
<i id="eyeIcon" class="bi bi-eye"></i>
</span>
</div>

<div class="d-grid">
<button class="btn btn-primary" name="submit">
<i class="bi bi-box-arrow-in-right"></i> Login
</button>
</div>

</form>

<div class="text-center mt-3">
<a href="forgot_password.php" class="text-warning fw-bold">
Forgot Password?
</a>
</div>

</div>
</div>

<script>
function togglePassword(){
  var p = document.getElementById("password");
  var i = document.getElementById("eyeIcon");

  if(p.type==="password"){
    p.type="text";
    i.classList.replace("bi-eye","bi-eye-slash");
  }else{
    p.type="password";
    i.classList.replace("bi-eye-slash","bi-eye");
  }
}
</script>

</body>
</html>
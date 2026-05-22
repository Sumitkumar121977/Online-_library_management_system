<?php
session_start();
include("../connection.php");

// ✅ LOGIN CHECK
if(!isset($_SESSION['student_username'])){
    header("Location: student_login.php");
    exit();
}

$username = $_SESSION['student_username'];

// ✅ UPDATE LOGIC
if(isset($_POST['update'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    // अगर password खाली है तो सिर्फ email update
    if(!empty($password)){
        $sql = "UPDATE student SET email=?, password=? WHERE username=?";
        $stmt = mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,"sss",$email,$password,$username);
    }else{
        $sql = "UPDATE student SET email=? WHERE username=?";
        $stmt = mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,"ss",$email,$username);
    }

    mysqli_stmt_execute($stmt);

    echo "<script>
    alert('Profile Updated Successfully');
    window.location='profile.php';
    </script>";
}

// ✅ FETCH DATA
$sql = "SELECT * FROM student WHERE username=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"s",$username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background: linear-gradient(135deg,#1e3c72,#2a5298);
}

.card{
  max-width:400px;
  margin:80px auto;
  padding:30px;
  border-radius:15px;
}
</style>

</head>

<body>

<div class="card bg-light">

<h3 class="text-center">✏️ Edit Profile</h3>

<form method="post">

<label>Username</label>
<input type="text" class="form-control mb-3"
value="<?php echo $user['username']; ?>" disabled>

<label>Email</label>
<input type="email" name="email" class="form-control mb-3"
value="<?php echo $user['email']; ?>" required>

<label>New Password</label>
<input type="password" name="password" class="form-control mb-3"
placeholder="Leave blank if not changing">

<button name="update" class="btn btn-success w-100">Update</button>

</form>

<a href="profile.php" class="btn btn-dark w-100 mt-2">Back</a>

</div>

</body>
</html>
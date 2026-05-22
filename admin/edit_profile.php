<?php
session_start();
include("../connection.php");

// ✅ FIXED SESSION CHECK
if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

$username = $_SESSION['admin_username'];
$msg = "";

// ✅ FETCH DATA (secure)
$sql = "SELECT * FROM admin WHERE username=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"s",$username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// UPDATE DATA
if(isset($_POST['update']))
{
    $new_username = trim($_POST['username']);
    $email = trim($_POST['email']);

    if(empty($new_username)){
        $msg = "Username required!";
    } else {

        // ✅ UPDATE QUERY (secure)
        $sql2 = "UPDATE admin SET username=?, email=? WHERE username=?";
        $stmt2 = mysqli_prepare($conn,$sql2);
        mysqli_stmt_bind_param($stmt2,"sss",$new_username,$email,$username);
        mysqli_stmt_execute($stmt2);

        // ✅ UPDATE SESSION
        $_SESSION['admin_username'] = $new_username;

        $msg = "✅ Profile Updated Successfully!";
        
        // refresh data
        $username = $new_username;
        $user['username'] = $new_username;
        $user['email'] = $email;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background: linear-gradient(135deg,#373B44,#4286f4);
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

<h3 class="text-center">Edit Profile</h3>

<?php if($msg!=""){ ?>
<div class="alert alert-info text-center"><?php echo $msg; ?></div>
<?php } ?>

<form method="post">

<input type="text" name="username" class="form-control mb-3"
value="<?php echo htmlspecialchars($user['username']); ?>" required>

<input type="email" name="email" class="form-control mb-3"
value="<?php echo htmlspecialchars($user['email']); ?>">

<button class="btn btn-primary w-100" name="update">Update Profile</button>

</form>

<div class="text-center mt-3">
<a href="profile.php">Back to Profile</a>
</div>

</div>

</body>
</html>
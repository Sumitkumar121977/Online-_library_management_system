<?php
session_start();
include("../connection.php");

// ✅ SESSION CHECK
if (!isset($_SESSION['student_username'])) {
    header("Location: student_login.php");
    exit();
}

$username = $_SESSION['student_username'];

// ✅ FETCH DATA
$sql = "SELECT * FROM student WHERE username=?";
$stmt = mysqli_prepare($conn, $sql);

if(!$stmt){
    die("Query Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    die("User not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  margin:0;
  background: linear-gradient(135deg,#141e30,#243b55);
  font-family: 'Segoe UI', sans-serif;
}

/* Topbar */
.topbar{
  background:#111;
  color:white;
  padding:12px 25px;
}

/* Center */
.profile-container{
  display:flex;
  justify-content:center;
  align-items:center;
  min-height:90vh;
}

/* Card */
.profile-card{
  width:420px;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  border-radius:20px;
  padding:30px;
  color:white;
  box-shadow:0 0 25px rgba(0,0,0,0.5);
  text-align:center;
}

/* Image */
.profile-img{
  width:110px;
  height:110px;
  border-radius:50%;
  border:3px solid white;
  margin-bottom:10px;
  object-fit: cover;
}

/* Table */
.profile-table{
  width:100%;
  margin-top:20px;
}

.profile-table td{
  padding:8px;
  border-bottom:1px solid rgba(255,255,255,0.2);
}

.label{
  font-weight:bold;
  text-align:left;
}

.value{
  text-align:right;
}

/* Buttons */
.btn-custom{
  margin-top:15px;
  width:100%;
}
</style>

</head>

<body>

<!-- 🔝 TOPBAR -->
<div class="topbar d-flex justify-content-between">
  <h5>📚 Student Panel</h5>
  <div>
    <?php echo $_SESSION['student_username']; ?> |
    <a href="dashboard.php" class="text-info">Dashboard</a> |
    <a href="../index.php" class="text-warning">Home</a> |
    <a href="logout.php" class="text-danger">Logout</a>
  </div>
</div>

<!-- PROFILE -->
<div class="profile-container">

<div class="profile-card">

<h3>👤 My Profile</h3>

<!-- IMAGE -->
<?php
$img = "s.jpg"; // 👈 agar image hai to yaha naam likho

if(file_exists($img)){
    echo "<img src='$img?v=".time()."' class='profile-img'>";
}else{
    echo "<img src='../images/default_avatar.png' class='profile-img'>";
}
?>

<h5>Welcome, <?php echo htmlspecialchars($user['username']); ?></h5>

<!-- TABLE -->
<table class="profile-table">

<tr>
<td class="label">Username</td>
<td class="value"><?php echo htmlspecialchars($user['username']); ?></td>
</tr>

<tr>
<td class="label">Email</td>
<td class="value"><?php echo htmlspecialchars($user['email'] ?? 'Not Available'); ?></td>
</tr>

<tr>
<td class="label">Role</td>
<td class="value">Student</td>
</tr>

</table>

<!-- BUTTONS -->
<a href="edit_profile.php" class="btn btn-primary btn-custom">Edit Profile</a>
<a href="dashboard.php" class="btn btn-light btn-custom">Back to Dashboard</a>

</div>

</div>

</body>
</html>
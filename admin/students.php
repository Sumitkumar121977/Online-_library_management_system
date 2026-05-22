<?php
session_start();
include("../connection.php");

// LOGIN CHECK
if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  margin:0;
  font-family: 'Segoe UI';
  background:#f4f6f9;
}

/* SIDEBAR */
.sidebar{
  position:fixed;
  width:230px;
  height:100%;
  background:#111;
  color:white;
  padding-top:20px;
}

.sidebar h4{
  text-align:center;
}

.sidebar a{
  display:block;
  color:white;
  padding:12px 20px;
  text-decoration:none;
}

.sidebar a:hover{
  background:#0d6efd;
}

/* MAIN */
.main{
  margin-left:230px;
  padding:20px;
}

/* TOPBAR */
.topbar{
  background:#0d6efd;
  color:white;
  padding:10px 15px;
  border-radius:10px;
  display:flex;
  justify-content:space-between;
}

/* CARD */
.card{
  margin-top:20px;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,0.2);
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <h4>📚 Admin</h4>

  <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="students.php"><i class="bi bi-people"></i> Students</a>
  <a href="view_books.php"><i class="bi bi-book"></i> Books</a>
  <a href="profile.php"><i class="bi bi-person"></i> Profile</a>
  <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">
  <div>Student Management</div>
  <div>Welcome, <?php echo $_SESSION['admin_username']; ?></div>
</div>

<!-- TABLE -->
<div class="card p-3">

<div class="d-flex justify-content-between align-items-center">
  <h4>Student List</h4>
  <a href="add_student.php" class="btn btn-success">
    <i class="bi bi-plus-circle"></i> Add Student
  </a>
</div>

<table class="table table-bordered table-striped mt-3">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Full Name</th>
<th>Roll No</th>
<th>Email</th>
<th>Username</th>
<th>Phone</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res = mysqli_query($conn,"SELECT * FROM student");

if($res && mysqli_num_rows($res) > 0){
    while($row = mysqli_fetch_assoc($res)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['roll_no']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['phone_no']; ?></td>

<td>
<a href="edit_student.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-primary">
Edit
</a>

<a href="delete_student.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-danger"
onclick="return confirm('Are you sure?')">
Delete
</a>
</td>

</tr>

<?php
    }
}else{
    echo "<tr><td colspan='7' class='text-center'>No Students Found</td></tr>";
}
?>

</tbody>
</table>

</div>

</div>

</body>
</html>
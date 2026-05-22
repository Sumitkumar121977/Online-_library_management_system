<?php
session_start();
include("../connection.php");

// ✅ FIXED SESSION CHECK
if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

// FETCH BOOKS
$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  background: linear-gradient(135deg, #1d2b64, #f8cdda);
}

.topbar{
  background:#212529;
  color:white;
  padding:10px 20px;
}

.sidebar{
  height:100vh;
  background:#343a40;
  color:white;
  padding-top:20px;
}

.sidebar a{
  color:white;
  display:block;
  padding:10px 20px;
  text-decoration:none;
}

.sidebar a:hover{
  background:#495057;
}

.table-box{
  background:white;
  padding:20px;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,0.3);
}
</style>

</head>

<body>

<!-- TOPBAR -->
<div class="topbar d-flex justify-content-between">
  <h5>📚 Admin Panel</h5>
  <div>
    Welcome, <?php echo $_SESSION['admin_username']; ?> |
    <a href="profile.php" class="text-info">Profile</a> |
    <a href="logout.php" class="text-danger">Logout</a>
  </div>
</div>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
  <h5 class="text-center">Menu</h5>

  <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="add_book.php"><i class="bi bi-plus-circle"></i> Add Book</a>
  <a href="view_books.php"><i class="bi bi-book"></i> View Books</a>

  <hr>

  <a href="issue_book.php"><i class="bi bi-journal-plus"></i> Issue Book</a>
  <a href="view_issue.php"><i class="bi bi-card-list"></i> Issued Books</a>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">

<h2 class="text-white mb-4">📚 Books List</h2>

<div class="table-box">

<table class="table table-bordered table-striped text-center">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Name</th>
<th>Authors</th>
<th>Edition</th>
<th>Status</th>
<th>Quantity</th>
<th>Department</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
if($result && mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['authors']); ?></td>
<td><?php echo htmlspecialchars($row['edition']); ?></td>
<td><?php echo htmlspecialchars($row['status']); ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo htmlspecialchars($row['department']); ?></td>

<td>
<a href="edit_book.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-primary">Edit</a>

<a href="delete_book.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-danger"
onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>

<?php
    }
}else{
    echo "<tr><td colspan='8'>No books found</td></tr>";
}
?>

</tbody>
</table>

</div>

</div>
</div>
</div>

</body>
</html>
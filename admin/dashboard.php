<?php
session_start();
include("../connection.php");

// ✅ FIXED SESSION CHECK
if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

// TOTAL BOOKS
$res = mysqli_query($conn,"SELECT COUNT(*) as total FROM books");
$data = mysqli_fetch_assoc($res);
$total_books = $data['total'];

// TOTAL ISSUED BOOKS
$res2 = mysqli_query($conn,"SELECT COUNT(*) as total FROM issue_book WHERE status='Issued'");
$data2 = mysqli_fetch_assoc($res2);
$total_issued = $data2['total'];

// TOTAL RETURNED BOOKS
$res3 = mysqli_query($conn,"SELECT COUNT(*) as total FROM issue_book WHERE status='Returned'");
$data3 = mysqli_fetch_assoc($res3);
$total_returned = $data3['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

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

.card-box{
  border-radius:15px;
  box-shadow:0 0 15px rgba(0,0,0,0.4);
  transition:0.3s;
}

.card-box:hover{
  transform:scale(1.05);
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
  <a href="students.php"><i class="bi bi-people"></i> Students</a>
  <a href="add_book.php"><i class="bi bi-plus-circle"></i> Add Book</a>
  <a href="view_books.php"><i class="bi bi-book"></i> View Books</a>
  <a href="request.php"><i class="bi bi-inbox"></i> Book Requests</a>

  <hr>

  <a href="issue_book.php"><i class="bi bi-journal-plus"></i> Issue Book</a>
  <a href="view_issue.php"><i class="bi bi-card-list"></i> Issued Books</a>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">

  <h2 class="text-white mb-4">Dashboard</h2>

  <div class="row">

    <!-- TOTAL BOOKS -->
    <div class="col-md-4">
      <div class="card card-box bg-primary text-white p-4 text-center">
        <h5>Total Books</h5>
        <h1><?php echo $total_books; ?></h1>
      </div>
    </div>

    <!-- ISSUED BOOKS -->
    <div class="col-md-4">
      <div class="card card-box bg-warning text-dark p-4 text-center">
        <h5>Issued Books</h5>
        <h1><?php echo $total_issued; ?></h1>
      </div>
    </div>

    <!-- RETURNED BOOKS -->
    <div class="col-md-4">
      <div class="card card-box bg-success text-white p-4 text-center">
        <h5>Returned Books</h5>
        <h1><?php echo $total_returned; ?></h1>
      </div>
    </div>

  </div>

  <!-- QUICK ACTION -->
  <div class="row mt-4">

    <div class="col-md-6">
      <div class="card card-box bg-info text-white p-4 text-center">
        <h5>Add New Book</h5>
        <a href="add_book.php" class="btn btn-light mt-2">Go</a>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card card-box bg-danger text-white p-4 text-center">
        <h5>Manage Books</h5>
        <a href="view_books.php" class="btn btn-light mt-2">Go</a>
      </div>
    </div>

  </div>

</div>

</div>
</div>

</body>
</html>
<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['student_username'])){
    header("Location: student_login.php");
    exit();
}

$student = $_SESSION['student_username'];

// ✅ TOTAL BOOKS (simple count - no error)
$total_books = 0;
$res1 = mysqli_query($conn,"SELECT COUNT(*) as total FROM books");
if($res1){
    $row1 = mysqli_fetch_assoc($res1);
    $total_books = $row1['total'];
}

// ✅ ISSUED BOOKS (current student)
$issued_books = 0;
$res2 = mysqli_query($conn,"
SELECT COUNT(*) as total 
FROM issue_book 
WHERE student_name='$student' AND status='Issued'
");
if($res2){
    $row2 = mysqli_fetch_assoc($res2);
    $issued_books = $row2['total'];
}

// ✅ RETURNED BOOKS (current student)
$returned_books = 0;
$res3 = mysqli_query($conn,"
SELECT COUNT(*) as total 
FROM issue_book 
WHERE student_name='$student' AND status='Returned'
");
if($res3){
    $row3 = mysqli_fetch_assoc($res3);
    $returned_books = $row3['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{margin:0;}

.sidebar{
  height:100vh;
  background:#212529;
  color:white;
  padding-top:20px;
}

.sidebar a{
  color:white;
  text-decoration:none;
  display:block;
  padding:12px;
}

.sidebar a:hover{
  background:#0d6efd;
}

.main{padding:20px;}

.card{
  border:none;
  border-radius:15px;
  box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
</style>

</head>

<body>

<!-- 🔝 NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand">📚 Library System</span>

  <div>
    <a href="index.php" class="btn btn-outline-light btn-sm me-2">🏠 Home</a>

    <span class="text-white me-3">
      👤 <?php echo $_SESSION['student_username']; ?>
    </span>

    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">

    <!-- 📂 SIDEBAR -->
    <div class="col-md-2 sidebar">
      <h5 class="text-center">Menu</h5>

      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="my_books.php"><i class="bi bi-book"></i> My Books</a>
      <a href="issued_books.php"><i class="bi bi-journal"></i> Issued Books</a>
      <a href="profile.php"><i class="bi bi-person"></i> Profile</a>
      <a href="index.php"><i class="bi bi-house"></i> Home</a>
      
    </div>

    <!-- 📊 MAIN -->
    <div class="col-md-10 main">

      <h3>Welcome, <?php echo $_SESSION['student_username']; ?> 👋</h3>
      <p class="text-muted">Dashboard Overview</p>

      <div class="row">

        <!-- Total Books -->
        <div class="col-md-4 mb-3">
          <div class="card bg-primary text-white p-3">
            <h5>Total Books</h5>
            <h2><?php echo $total_books; ?></h2>
          </div>
        </div>

        <!-- Issued -->
        <div class="col-md-4 mb-3">
          <div class="card bg-success text-white p-3">
            <h5>My Issued Books</h5>
            <h2><?php echo $issued_books; ?></h2>
          </div>
        </div>

        <!-- Returned -->
        <div class="col-md-4 mb-3">
          <div class="card bg-warning text-dark p-3">
            <h5>Returned Books</h5>
            <h2><?php echo $returned_books; ?></h2>
          </div>
        </div>

      </div>

      <!-- Activity -->
      <div class="card mt-4 p-3">
        <h5>Recent Activity</h5>

        <table class="table table-bordered mt-3">
          <tr>
            <th>Book Name</th>
            <th>Issue Date</th>
            <th>Status</th>
          </tr>

          <?php
          $activity = mysqli_query($conn,"
          SELECT * FROM issue_book 
          WHERE student_name='$student' 
          ORDER BY id DESC LIMIT 5
          ");

          while($row = mysqli_fetch_assoc($activity)){
          ?>

          <tr>
            <td><?php echo $row['book_name']; ?></td>
            <td><?php echo $row['issue_date']; ?></td>
            <td>
              <?php if($row['status']=='Returned'){ ?>
                <span class="badge bg-success">Returned</span>
              <?php } else { ?>
                <span class="badge bg-warning">Issued</span>
              <?php } ?>
            </td>
          </tr>

          <?php } ?>

        </table>

      </div>

    </div>

  </div>
</div>

</body>
</html>
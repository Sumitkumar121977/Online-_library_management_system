<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['student_username'])){
    header("Location: student_login.php");
    exit();
}

$fine_per_day = 5;

// ✅ RETURN BOOK LOGIC
if(isset($_GET['return_id'])){
    $id = $_GET['return_id'];

    mysqli_query($conn, "UPDATE issue_book SET status='Returned' WHERE id='$id'");

    echo "<script>
    alert('Book Returned Successfully');
    window.location='issued_books.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Issued Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{margin:0;}
.card{
  border-radius:15px;
  box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand">📚 Library</span>

  <div>
    <a href="index.php" class="btn btn-outline-light btn-sm">🏠 Home</a>
    <a href="dashboard.php" class="btn btn-primary btn-sm">Dashboard</a>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-4">

<h3>📖 My Issued Books</h3>

<div class="card p-3 mt-3">

<table class="table table-bordered text-center">
<tr>
  <th>Book Name</th>
  <th>Issue Date</th>
  <th>Return Date</th>
  <th>Status</th>
  <th>Fine</th>
  <th>Action</th>
</tr>

<?php
$username = $_SESSION['student_username'];

$res = mysqli_query($conn, "SELECT * FROM issue_book WHERE student_name='$username'");

while($row = mysqli_fetch_assoc($res)){

    $today = date("Y-m-d");
    $return_date = $row['return_date'];

    $fine = 0;

    if($today > $return_date && $row['status'] != 'Returned'){
        $days_late = floor((strtotime($today) - strtotime($return_date)) / (60*60*24));
        $fine = $days_late * $fine_per_day;
    }
?>

<tr>
  <td><?php echo $row['book_name']; ?></td>
  <td><?php echo $row['issue_date']; ?></td>
  <td><?php echo $row['return_date']; ?></td>

  <td>
    <?php if($row['status'] == 'Returned'){ ?>
        <span class="badge bg-success">Returned</span>
    <?php } else { ?>
        <span class="badge bg-warning">Issued</span>
    <?php } ?>
  </td>

  <td>
    <?php if($fine > 0){ ?>
        <span class="text-danger">₹<?php echo $fine; ?></span>
    <?php } else { ?>
        ₹0
    <?php } ?>
  </td>

  <td>
    <?php if($row['status'] != 'Returned'){ ?>
        <a href="?return_id=<?php echo $row['id']; ?>" 
           class="btn btn-success btn-sm"
           onclick="return confirm('Return this book?')">
           Return
        </a>
    <?php } else { ?>
        <span class="text-muted">Done</span>
    <?php } ?>
  </td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
<?php
session_start();
include("../connection.php");

// ✅ LOGIN CHECK
if(!isset($_SESSION['student_username'])){
    header("Location: student_login.php");
    exit();
}

$username = $_SESSION['student_username'];

// ✅ FETCH STUDENT BOOKS
$sql = "SELECT * FROM issue_book WHERE student_name=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background:#f4f6f9;
}

.container{
  margin-top:30px;
}

.card{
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
    <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
    <a href="../index.php" class="btn btn-outline-light btn-sm me-2">Home</a>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container">

<div class="card p-4">

<h4 class="mb-3">📚 My Issued Books</h4>

<table class="table table-bordered text-center">

<tr class="table-dark">
  <th>ID</th>
  <th>Book Name</th>
  <th>Issue Date</th>
  <th>Return Date</th>
  <th>Status</th>
  <th>Fine</th>
  <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){

    // ✅ Fine Calculation
    $fine = 0;
    $today = date("Y-m-d");

    if($row['status'] != "Returned" && $row['return_date'] < $today){
        $days = floor((strtotime($today) - strtotime($row['return_date'])) / (60*60*24));
        $fine = $days * 5; // ₹5 per day
    }

    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['book_name']}</td>
    <td>{$row['issue_date']}</td>
    <td>{$row['return_date']}</td>
    <td>{$row['status']}</td>
    <td>₹ $fine</td>
    <td>";

    // ✅ RETURN BUTTON
    if($row['status'] != "Returned"){
        echo "<a href='return_book.php?id={$row['id']}' class='btn btn-success btn-sm'>Return</a>";
    } else {
        echo "<span class='text-success'>Done</span>";
    }

    echo "</td></tr>";
}
?>

</table>

</div>

</div>

</body>
</html>
<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Book</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
  background: linear-gradient(135deg, #74ebd5, #ACB6E5); /* light blue gradient */
  min-height:100vh;
}

/* Card style */
.form-box{
  background: white;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* Title */
.title{
  text-align:center;
  font-weight:bold;
  margin-bottom:20px;
  color:#0d6efd;
}

</style>

</head>

<body>

<div class="container mt-5">

<a href="dashboard.php" class="btn btn-dark mb-3">⬅ Back</a>

<div class="col-md-6 mx-auto form-box">

<h3 class="title">📚 Add New Book</h3>

<form method="post">

<input class="form-control mb-3" type="text" name="name" placeholder="Book Name" required>

<input class="form-control mb-3" type="text" name="authors" placeholder="Author" required>

<input class="form-control mb-3" type="text" name="edition" placeholder="Edition">

<input class="form-control mb-3" type="text" name="status" placeholder="Status">

<input class="form-control mb-3" type="number" name="quantity" placeholder="Quantity">

<input class="form-control mb-3" type="text" name="department" placeholder="Department">

<button class="btn btn-primary w-100" name="submit">Add Book</button>

</form>

</div>
</div>

<?php

if(isset($_POST['submit']))
{
    mysqli_query($conn,"INSERT INTO books(name,authors,edition,status,quantity,department)
    VALUES('$_POST[name]','$_POST[authors]','$_POST[edition]','$_POST[status]','$_POST[quantity]','$_POST[department]')");

    echo "<script>alert('Book Added Successfully'); window.location='view_books.php';</script>";
}
?>

</body>
</html>
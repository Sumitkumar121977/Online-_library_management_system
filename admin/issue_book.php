<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_POST['issue'])){
    mysqli_query($conn,"INSERT INTO issue_book(student_name,book_name,issue_date,return_date,status)
    VALUES('$_POST[student]','$_POST[book]','$_POST[issue_date]','$_POST[return_date]','Issued')");

    echo "<script>alert('Book Issued Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Issue Book</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Background */
body{
  margin:0;
  padding:0;
  background: linear-gradient(135deg,#1d2b64,#f8cdda);
  font-family: 'Segoe UI';
}

/* Center */
.container-box{
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}

/* Card */
.form-card{
  width:400px;
  padding:30px;
  border-radius:15px;
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(10px);
  box-shadow:0 0 20px rgba(0,0,0,0.4);
  color:white;
}

/* Inputs */
.form-control{
  border-radius:10px;
}

/* Button */
.btn{
  border-radius:10px;
  font-weight:bold;
}

/* Title */
.title{
  text-align:center;
  margin-bottom:20px;
}

</style>

</head>

<body>

<div class="container-box">

<div class="form-card">

<h3 class="title">📚 Issue Book</h3>

<form method="post">

<!-- Student -->
<select name="student" class="form-control mb-3" required>
<option value="">Select Student</option>
<?php
$res = mysqli_query($conn,"SELECT fullname FROM student");
while($row=mysqli_fetch_assoc($res)){
echo "<option value='{$row['fullname']}'>{$row['fullname']}</option>";
}
?>
</select>

<!-- Book -->
<select name="book" class="form-control mb-3" required>
<option value="">Select Book</option>
<?php
$res = mysqli_query($conn,"SELECT name FROM books");
while($row=mysqli_fetch_assoc($res)){
echo "<option value='{$row['name']}'>{$row['name']}</option>";
}
?>
</select>

<!-- Dates -->
<input type="date" name="issue_date" class="form-control mb-3" required>
<input type="date" name="return_date" class="form-control mb-3" required>

<!-- Button -->
<div class="d-grid">
<button class="btn btn-success" name="issue">Issue Book</button>
</div>

</form>

</div>

</div>

</body>
</html>
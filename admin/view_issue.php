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
<title>Issued Books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Issued Books</h3>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Student</th>
<th>Book</th>
<th>Issue Date</th>
<th>Return Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res = mysqli_query($conn,"SELECT * FROM issue_book");

if(mysqli_num_rows($res)>0){
    while($row=mysqli_fetch_assoc($res)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['book_name']; ?></td>
<td><?php echo $row['issue_date']; ?></td>
<td><?php echo $row['return_date']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>
<?php if($row['status']=="Issued"){ ?>
<a href="return_book.php?id=<?php echo $row['id']; ?>" 
class="btn btn-success btn-sm">Return</a>
<?php } ?>
</td>

</tr>

<?php
    }
}else{
    echo "<tr><td colspan='7' class='text-center'>No Records</td></tr>";
}
?>

</tbody>
</table>

</body>
</html>
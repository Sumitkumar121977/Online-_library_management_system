<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* 🌈 Background Gradient */
body{
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
}

/* 📦 Card Container */
.main-box{
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

/* 📊 Table Styling */
.table{
    border-radius: 10px;
    overflow: hidden;
}

/* Hover Effect */
.table tbody tr:hover{
    background-color: #f1f3ff;
    transform: scale(1.01);
    transition: 0.2s;
}

/* Buttons */
.btn{
    transition: 0.3s;
}

.btn:hover{
    transform: scale(1.1);
}

/* Title */
.title{
    color: white;
    font-weight: bold;
    text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
}

</style>
</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4 title">📥 Book Requests</h2>

<div class="main-box">

<div class="table-responsive">

<table class="table table-bordered text-center align-middle">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>User</th>
<th>Book</th>
<th>Author</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res = mysqli_query($conn,"SELECT * FROM book_request ORDER BY id DESC");

if(!$res){
    die("Query Failed: " . mysqli_error($conn));
}

if(mysqli_num_rows($res) == 0){
    echo "<tr><td colspan='6' class='text-danger'>No Requests Found</td></tr>";
}

while($row = mysqli_fetch_assoc($res))
{
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['username']); ?></td>
<td><?php echo htmlspecialchars($row['book_name']); ?></td>
<td><?php echo htmlspecialchars($row['authors']); ?></td>

<td>
<?php
if($row['status']=="pending"){
    echo "<span class='badge bg-warning text-dark'>Pending</span>";
} elseif($row['status']=="approved"){
    echo "<span class='badge bg-success'>Approved</span>";
} else {
    echo "<span class='badge bg-danger'>Rejected</span>";
}
?>
</td>

<td>
<?php if($row['status']=="pending"){ ?>
<a href="approve.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Approve</a>
<a href="reject.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Reject</a>
<?php } else { ?>
<span class="text-muted">No Action</span>
<?php } ?>
</td>

</tr>
<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>
<?php
session_start();

// ================= DEBUG & DB CONNECTION =================
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../connection.php";   // Database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Books</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: lightseagreen;
}
.main-content{
    margin-top: 20px;
}
</style>
</head>

<body>

<!-- Navbar -->
<?php include "../navbar.php"; ?>

<div class="container-fluid main-content">

<h2 class="text-center mt-4">📚 List Of Books</h2>

<div class="table-responsive">

<?php
// ================= FETCH BOOKS =================
$res = mysqli_query($conn, "SELECT * FROM books ORDER BY name ASC");

echo "<table class='table table-bordered table-hover text-center'>";
echo "<tr class='table-dark'>";
echo "<th>ID</th>";
echo "<th>Book Name</th>";
echo "<th>Author</th>";
echo "<th>Edition</th>";
echo "<th>Status</th>";
echo "<th>Quantity</th>";
echo "<th>Department</th>";
echo "<th>Action</th>";
echo "</tr>";

while($row = mysqli_fetch_assoc($res))
{
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['authors']."</td>";
    echo "<td>".$row['edition']."</td>";
    echo "<td>".$row['status']."</td>";
    echo "<td>".$row['quantity']."</td>";
    echo "<td>".$row['department']."</td>";

    echo "<td>
        <form method='post'>
            <input type='hidden' name='book_name' value='".$row['name']."'>
            <input type='hidden' name='authors' value='".$row['authors']."'>
            <button class='btn btn-primary btn-sm' name='request'>Request</button>
        </form>
    </td>";

    echo "</tr>";
}
echo "</table>";


// ================= REQUEST BOOK =================
if(isset($_POST['request']))
{
    $username = $_SESSION['student_username']; // make sure login working
    $book_name = $_POST['book_name'];
    $authors = $_POST['authors'];

    $query = "INSERT INTO book_request(username, book_name, authors)
              VALUES('$username','$book_name','$authors')";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('✅ Request Sent Successfully');</script>";
    } else {
        echo "<script>alert('❌ Error sending request');</script>";
    }
}
?>

</div>
</div>

</body>
</html>
<?php
session_start();
include("../connection.php");

// SESSION CHECK
if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

// VALIDATE ID
if(!isset($_GET['id'])){
    die("Invalid Request");
}

$id = $_GET['id'];

// FETCH BOOK DATA (SAFE)
$sql = "SELECT * FROM books WHERE id=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
} else {
    die("Book not found");
}

// UPDATE BOOK
if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $authors = $_POST['authors'];

    if(empty($name) || empty($authors)){
        $error = "All fields required!";
    } else {

        $sql = "UPDATE books SET name=?, authors=? WHERE id=?";
        $stmt = mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,"ssi",$name,$authors,$id);

        if(mysqli_stmt_execute($stmt)){
            echo "<script>
            alert('Book Updated Successfully');
            window.location='view_books.php';
            </script>";
        } else {
            $error = "Update Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Book</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background: linear-gradient(135deg, #1d2b64, #f8cdda);
}
.form-box{
  background:white;
  padding:30px;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,0.3);
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="form-box">

<a href="view_books.php" class="btn btn-secondary mb-3">⬅ Back</a>

<h2 class="mb-4">Edit Book</h2>

<!-- ERROR MESSAGE -->
<?php if(!empty($error)){ ?>
<div class="alert alert-danger">
  <?php echo $error; ?>
</div>
<?php } ?>

<form method="post">

<input class="form-control mb-3" type="text" name="name" 
value="<?php echo $row['name']; ?>" placeholder="Book Name" required>

<input class="form-control mb-3" type="text" name="authors" 
value="<?php echo $row['authors']; ?>" placeholder="Authors" required>

<button class="btn btn-success" name="update">Update Book</button>

</form>

</div>

</div>

</body>
</html>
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

// CHECK BOOK EXISTS (optional but safe)
$sql = "SELECT id FROM books WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 0){
    die("Book not found");
}

// DELETE QUERY (SAFE)
$sql = "DELETE FROM books WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if(mysqli_stmt_execute($stmt)){
    header("Location: view_books.php");
    exit();
} else {
    echo "Delete Failed!";
}
?>
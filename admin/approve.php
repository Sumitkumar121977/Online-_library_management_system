<?php
session_start();
include("../connection.php");

// CHECK ADMIN LOGIN
if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

// GET ID
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // UPDATE STATUS
    $query = "UPDATE book_request SET status='approved' WHERE id='$id'";
    mysqli_query($conn,$query);

    header("Location: request.php");
    exit();
}
?>
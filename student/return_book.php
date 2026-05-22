<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['student_username'])){
    header("Location: student_login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    mysqli_query($conn,"UPDATE issue_book SET status='Returned' WHERE id='$id'");

    header("Location: my_books.php");
}
?>
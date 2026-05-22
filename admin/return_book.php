<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn,"UPDATE issue_book SET status='Returned' WHERE id='$id'");

header("Location: view_issue.php");
exit();
?>
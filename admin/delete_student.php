<?php
session_start();
include("../connection.php");

if(!isset($_SESSION['admin_username'])){
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM student WHERE id='$id'");

header("Location: students.php");
?>
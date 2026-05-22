<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library"; // change if your DB name is different

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
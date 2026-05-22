<?php
include "../connection.php";   // FIRST connection
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- ✅ SAME Bootstrap as navbar -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
body{
    margin:0;
    padding:0;
    background: url("9.jpg") no-repeat center center fixed;
    background-size: cover;
}

/* overlay */
.overlay{
    min-height: 100vh;
    background: rgba(0,0,0,0.1);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* box */
.wrapper{
    width: 700px;
    padding: 30px;
    border-radius: 10px;
    background: rgba(0,0,0,0.8);
    color: white;
    box-shadow: 0 0 15px blue;
}

/* input */
.form-control{
    height: 50px;
}

/* scroll */
.scroll{
    height: 250px;
    overflow-y: auto;
    margin-top: 15px;
}
</style>

</head>

<body>

<!-- ✅ Navbar INSIDE body -->
<?php include "../navbar.php"; ?>

<div class="overlay">

<div class="wrapper">

<h3 class="text-center">Feedback</h3>
<p class="text-center">If you have any suggestions or questions, comment below</p>

<form method="post">
<input class="form-control" type="text" name="comment" placeholder="Write something..." required>
<br>
<div class="text-center">
<button class="btn btn-primary" type="submit" name="submit">Comment</button>
</div>
</form>

<div class="scroll">

<?php
// INSERT
if(isset($_POST['submit']))
{
    $comment = $_POST['comment'];
    mysqli_query($conn, "INSERT INTO comments(comment) VALUES('$comment')");
}

// DISPLAY
$res = mysqli_query($conn, "SELECT * FROM comments ORDER BY id DESC");

echo "<table class='table table-bordered' style='background:white; color:black;'>";

while($row = mysqli_fetch_assoc($res))
{
    echo "<tr>";
    echo "<td>".$row['comment']."</td>";
    echo "</tr>";
}

echo "</table>";
?>

</div>

</div>

</div>

</body>
</html>
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Online Library Management System</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

.wrapper {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* HEADER */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: black;
    padding: 10px 20px;
    color: white;
}

header .logo {
    display: flex;
    align-items: center;
}

header .logo img {
    width: 150px;
}

header h1 {
    font-size: 16px;
    margin-left: 15px;
}

nav ul {
    list-style: none;
    display: flex;
    gap: 20px;
    align-items: center;
}

nav ul li a {
    color: white;
    text-decoration: none;
    font-weight: bold;
}

/* Buttons */
.logout-btn {
    background: red;
    padding: 5px 12px;
    border-radius: 5px;
}

.dashboard-btn {
    background: #0d6efd;
    padding: 5px 12px;
    border-radius: 5px;
}

/* SECTION */
section {
    flex: 1;
    background: url("b2.jpeg") no-repeat center center;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
}

.box {
    background: rgba(0,0,0,0.7);
    color: white;
    text-align: center;
    padding: 40px 30px;
    border-radius: 10px;
}

/* FOOTER */
footer {
    width: 100%;
    background-color: black;
    color: white;
    text-align: center;
}

.social-icons {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 10px;
}

.fa {
    margin: 5px;
    padding: 12px;
    font-size: 18px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
}

.fa-facebook { background: #3B5998; }
.fa-twitter { background: #55ACEE; }
.fa-google { background: #dd4b39; }
.fa-instagram { background: #E1306C; }
.fa-youtube { background: #FF0000; }
</style>
</head>

<body>
<div class="wrapper">

<!-- HEADER -->
<header>
    <div class="logo">
        <img src="book.jpg" alt="Library Logo">
        <h1>ONLINE LIBRARY MANAGEMENT SYSTEM</h1>
    </div>

    <nav>
        <ul>

            <!-- ALWAYS SHOW -->
            <li><a href="index.php">HOME</a></li>
            <li><a href="books.php">BOOKS</a></li>
            <li><a href="feedback.php">FEEDBACK</a></li>

            <?php if(isset($_SESSION['student_username'])): ?>

                <!-- ✅ DASHBOARD -->
                <li>
                    <a href="dashboard.php" class="dashboard-btn">
                        📊 DASHBOARD
                    </a>
                </li>

                <!-- USER -->
                <li style="color:#00ffcc; font-weight:bold;">
                    👤 <?php echo $_SESSION['student_username']; ?>
                </li>

                <!-- LOGOUT -->
                <li>
                    <a href="logout.php" class="logout-btn">LOGOUT</a>
                </li>

            <?php else: ?>

                <!-- BEFORE LOGIN -->
                <li><a href="student_login.php">STUDENT LOGIN</a></li>

            <?php endif; ?>

        </ul>
    </nav>
</header>

<!-- SECTION -->
<section>
    <div class="box">

        <?php if(isset($_SESSION['student_username'])): ?>

            <h1>WELCOME, <?php echo $_SESSION['student_username']; ?> 🎉</h1>
            <p>Go to your dashboard to manage books</p>

        <?php else: ?>

            <h1>WELCOME TO LIBRARY</h1>
            <h2>Opens at :- 09:00 am</h2>
            <h2>Closes at :- 07:00 pm</h2>

        <?php endif; ?>

    </div>
</section>

<!-- FOOTER -->
<footer>
    <h4>Contact us through social media</h4>
    <div class="social-icons">
        <a href="#" class="fa fa-facebook" target="_blank"></a>
        <a href="#" class="fa fa-twitter" target="_blank"></a>
        <a href="#" class="fa fa-google" target="_blank"></a>
        <a href="#" class="fa fa-instagram" target="_blank"></a>
        <a href="#" class="fa fa-youtube" target="_blank"></a>
    </div>
    <p>Email: Sumitkumarstm@gmail.com | Mobile: +91 7488689194</p>
    <p>© 2026 Online Library Management System</p>
</footer>

</div>
</body>
</html>
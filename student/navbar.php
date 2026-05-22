<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

    <!-- LOGO -->
    <a class="navbar-brand" href="/library/index.php">ONLINE LIBRARY</a>

    <!-- TOGGLE -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- CONTENT -->
    <div class="collapse navbar-collapse" id="navbarNav">

      <!-- LEFT -->
      <ul class="navbar-nav me-auto">

        <li class="nav-item">
          <a class="nav-link" href="/library/index.php">HOME</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/library/student/books.php">BOOKS</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/library/student/feedback.php">FEEDBACK</a>
        </li>

      </ul>

      <!-- RIGHT -->
      <ul class="navbar-nav ms-auto">

        <?php if(isset($_SESSION['student_username'])): ?>

          <li class="nav-item">
            <span class="nav-link text-info">
              Welcome <?php echo $_SESSION['student_username']; ?>
            </span>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="/library/student/logout.php">Logout</a>
          </li>

        <?php else: ?>

          <li class="nav-item">
            <a class="nav-link" href="/library/student/student_login.php">Login</a>
          </li>

        <?php endif; ?>

      </ul>

    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
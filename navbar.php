<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>
		 <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	</title>
</head>
<body>
  
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container-fluid">

      <!-- Logo + Title -->
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="book.jpg" width="80" height="70" class="me-2">
        ONLINE LIBRARY MANAGEMENT SYSTEM
      </a>

      <!-- Toggle -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">

        <!-- Left Menu -->
        <ul class="navbar-nav me-auto">

          <li class="nav-item">
            <a class="nav-link active" href="index.php">HOME</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="books.php">BOOKS</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="feedback.php">FEEDBACK</a>
          </li>

        </ul>

        <!-- Right Buttons -->
        <ul class="navbar-nav align-items-center">

          <li class="nav-item">
            <a class="btn btn-outline-light nav-btn" href="student_login.php">
              <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
          </li>

          <li class="nav-item">
            <a class="btn btn-outline-warning nav-btn" href="student_login.php">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </li>

          <li class="nav-item">
            <a class="btn btn-warning text-dark nav-btn" href="registration.php">
              <i class="bi bi-person-plus"></i> Sign Up
            </a>
          </li>

        </ul>

      </div>
    </div>
  </nav>

</body>
</html>
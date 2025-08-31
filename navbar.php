<?php
// session_start();

// // Check if user is logged in
// if (!isset($_SESSION['id'])) {
//     echo "Access denied, please <a href='login.php'>login</a>";
//     exit();
// }

include('conn.php');
?>

<link rel="stylesheet" href="navbar.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <!-- Brand Name -->
    <a class="navbar-brand" href="home.php" style="font-size: 25px;">Gym Management System</a>

    <!-- Navbar Toggler Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="<?php echo ($role == 'admin') ? 'admin.php' : 'home.php'; ?>">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="duration.php">Duration</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="schedule.php">Schedule</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-danger text-white px-3 logout" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
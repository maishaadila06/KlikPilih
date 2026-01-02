<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
$role = $_SESSION['role'];
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <title>Dashboard</title>

  <style>
    /* Sidebar full height */
    .sidebar {
      width: 250px;
      height: 100vh;
      background-color: #004768ff;
      /* Warna biru sama seperti navbar */
      position: fixed;
      top: 56px;
      /* tinggi navbar */
      left: 0;
      padding-top: 20px;
      color: white;
    }

    /* Konten bergeser ke kanan */
    .content {
      margin-left: 250px;
      margin-top: 70px;
      padding: 20px;
    }

    .nav-link {
      color: white;
      font-size: 16px;
      padding: 10px 20px;
    }

    .nav-link:hover {
      background-color: gold;
      color: black !important;
      border-radius: 6px;
    }

    hr {
      margin: 5px 0;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
  </style>

</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-info fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand text-white" href="#">SELAMAT DATANG, <?= $_SESSION['username']; ?></a>

      <div class="d-flex align-items-center">
        <i class="fas fa-envelope-square me-3 text-white"></i>
        <i class="fas fa-bell-slash me-3 text-white"></i>
        <i class="fas fa-user-circle me-3 text-white"></i>
        <a href="logout.php" class="text-white"><i class="fas fa-sign-out-alt"></i></a>
      </div>
    </div>
  </nav>

  <!-- Sidebar -->
<div class="sidebar">
  <ul class="nav flex-column">
    <li class="nav-item">
      <a class="nav-link active" href="dashboard.php">
        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
      </a>
      <hr>
    </li>

    <?php if ($role === 'mahasiswa' || $role === 'admin'): ?>
      <li class="nav-item">
        <a class="nav-link" href="mahasiswa.php">
          <i class="fas fa-user-graduate me-2"></i>Daftar Mahasiswa
        </a>
        <hr>
      </li>
    <?php endif; ?>

    <?php if ($role === 'dosen' || $role === 'admin'): ?>
      <li class="nav-item">
        <a class="nav-link" href="dosen.php">
          <i class="fas fa-chalkboard-teacher me-2"></i>Daftar Dosen
        </a>
        <hr>
      </li>
    <?php endif; ?>

    <?php if ($role === 'pegawai' || $role === 'admin'): ?>
      <li class="nav-item">
        <a class="nav-link" href="pegawai.php">
          <i class="fas fa-users me-2"></i>Daftar Pegawai
        </a>
        <hr>
      </li>
    <?php endif; ?>
  </ul>
</div>

  <!-- Content -->
  <div class="content">
    <h3><i class="fas fa-tachometer-alt me-2"></i> Dashboard</h3>
    <hr>

    <div class="row text-white">

      <div class="col-md-4">
        <div class="card bg-primary mb-3">
          <div class="card-body">
            <h5 class="card-title"><i class="fas fa-user-graduate me-2"></i>Mahasiswa</h5>
            <p class="card-text">Total: 100</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card bg-success mb-3">
          <div class="card-body">
            <h5 class="card-title"><i class="fas fa-chalkboard-teacher me-2"></i>Dosen</h5>
            <p class="card-text">Total: 50</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card bg-warning mb-3">
          <div class="card-body">
            <h5 class="card-title"><i class="fas fa-users me-2"></i>Pegawai</h5>
            <p class="card-text">Total: 30</p>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
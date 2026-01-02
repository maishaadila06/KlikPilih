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

  <title>Daftar Mahasiswa</title>

  <style>
    /* Sidebar full height */
    .sidebar {
      width: 250px;
      height: 100vh;
      background-color: #17A2B8; /* Warna biru */
      position: fixed;
      top: 56px; /* tinggi navbar */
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
      margin: 5px 15px;
      border: 1px solid rgba(255,255,255,0.3);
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
    <h3><i class="fas fa-user-graduate me-2"></i> Daftar Mahasiswa</h3>
    <hr>

    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
      <i class="fas fa-plus-circle me-2"></i>Tambah Data Mahasiswa
    </button>

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="tambahDataModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Data Mahasiswa</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form action="tambah_mhs.php" method="POST">

              <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" class="form-control" name="nim" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" class="form-control" name="nama" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <input type="text" class="form-control" name="jurusan" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Angkatan</label>
                <input type="text" class="form-control" name="angkatan" required>
              </div>

              <button type="submit" class="btn btn-primary">Simpan</button>

            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Edit Data -->
    <div class="modal fade" id="editDataModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Edit Data Mahasiswa</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <form action="ubah_mhs.php" method="POST">

              <input type="hidden" id="edit-nim" name="nim">

              <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" class="form-control" id="edit-nama" name="nama" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <input type="text" class="form-control" id="edit-jurusan" name="jurusan" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Angkatan</label>
                <input type="text" class="form-control" id="edit-angkatan" name="angkatan" required>
              </div>

              <button type="submit" class="btn btn-primary">Update</button>

            </form>
          </div>

        </div>
      </div>
    </div>

    <!-- Tabel Mahasiswa -->
    <table class="table table-bordered table-striped mt-3">
      <thead class="table-info">
        <tr>
          <th>NO</th>
          <th>NIM</th>
          <th>NAMA</th>
          <th>JURUSAN</th>
          <th>ANGKATAN</th>
          <th>AKSI</th>
        </tr>
      </thead>

      <tbody>
        <?php
        include 'koneksi.php';
        $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
        $no = 1;

        while ($row = mysqli_fetch_assoc($query)) { ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nim']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['jurusan']; ?></td>
            <td><?= $row['angkatan']; ?></td>

            <td>
              <button class="btn btn-success btn-sm edit-button"
                data-bs-toggle="modal" data-bs-target="#editDataModal"
                data-nim="<?= $row['nim']; ?>"
                data-nama="<?= $row['nama']; ?>"
                data-jurusan="<?= $row['jurusan']; ?>"
                data-angkatan="<?= $row['angkatan']; ?>">
                <i class="fas fa-edit"></i>
              </button>

              <a href="hapus_mhs.php?nim=<?= $row['nim']; ?>"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin menghapus data ini?')">
                <i class="fas fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php } ?>
      </tbody>

    </table>

  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.edit-button').forEach(btn => {
        btn.addEventListener('click', function () {
          document.getElementById('edit-nim').value = this.dataset.nim;
          document.getElementById('edit-nama').value = this.dataset.nama;
          document.getElementById('edit-jurusan').value = this.dataset.jurusan;
          document.getElementById('edit-angkatan').value = this.dataset.angkatan;
        });
      });
    });
  </script>

</body>
</html>

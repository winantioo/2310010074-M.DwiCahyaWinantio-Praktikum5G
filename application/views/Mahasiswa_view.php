<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Database Mahasiswa/i - Created 
     M. Dwi Cahya Winantio - 2310010074</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Google Font from Header -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">

  <style>
    body {
      background: radial-gradient(circle at top, #000, #1a0000, #0a0a0a);
      color: #f8f9fa;
      font-family: 'Cinzel Decorative', serif;
      overflow-x: hidden;
      min-height: 100vh;
    }

    /* ===== HEADER AVENGERS ===== */
    #loadingScreen {
      position: fixed;
      z-index: 9999;
      background: #000;
      top: 0; left: 0;
      width: 100%; height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    #loadingScreen img {
    width: 240px;
    animation: zoomIn 1.2s ease-in-out infinite alternate;{
}

}

@keyframes zoomIn {
    0% { transform: scale(0.8); opacity: 0.7; }
    100% { transform: scale(1.2); opacity: 1; }
}

    }
    @keyframes pulse {
      0% { transform: scale(0.95); opacity: 0.7; }
      100% { transform: scale(1.15); opacity: 1; }
    }
    @keyframes spinGlow {
      0% { filter: drop-shadow(0 0 2px #ff0000); transform: rotate(0deg); }
      50% { filter: drop-shadow(0 0 15px #ff4646); }
      100% { transform: rotate(360deg); }
    }
    .navbar-avengers {
      background: linear-gradient(90deg, #c11d1d, #8b0000);
      font-family: 'Bebas Neue', sans-serif;
      letter-spacing: 1px;
    }

    /* ===== BLACK METAL UI ===== */
    .card {
      background: rgba(15, 15, 15, 0.9);
      border: 2px solid #ff0000;
      border-radius: 10px;
      box-shadow: 0 0 25px rgba(255, 0, 0, 0.5);
    }

    .header {
      text-align: center;
      margin-bottom: 30px;
    }
    .header h1 {
      font-size: 2.5rem;
      text-transform: uppercase;
      font-weight: bold;
      color: #ff1c1c;
      text-shadow: 0 0 15px #ff0000;
    }

    th { background-color: #330000; color: #ff4d4d; }
    td { background-color: rgba(20, 0, 0, 0.6); }

    .btn-success { background-color: #660000; border: 1px solid #ff0000; }
    .btn-success:hover { background-color: #990000; }
    .btn-warning { background-color: #b30000; border: 1px solid #ff4d4d; }
    .btn-danger { background-color: #ff0000; }
    .btn-info { background-color: #4d0000; border: 1px solid #ff4d4d; }

    .fire {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: url('https://i.ibb.co/tBsjzYZ/fire.gif') center/cover no-repeat;
      opacity: 0.15; pointer-events: none;
    }
  </style>
</head>

<body>

<!-- 🔥 Loading Screen -->
<div id="loadingScreen">
    <img src="<?php echo base_url('assets/img/skull.png'); ?>">
</div>

<!-- 🔥 Navbar Avengers -->
<nav class="navbar navbar-expand-lg navbar-avengers shadow">
  <div class="container">
    <a class="navbar-brand text-white" style="font-size:28px;">
        CRUD MAHASISWA/I
    </a>
    <div>
      <a href="<?php echo site_url('mahasiswa'); ?>" class="btn btn-dark btn-sm">Mahasiswa</a>
      <a href="<?php echo site_url('prodi'); ?>" class="btn btn-dark btn-sm">Prodi</a>
    </div>
  </div>
</nav>

<div class="fire"></div>

<div class="container py-5 position-relative">
  <div class="header">
    <h1><i class="fa-solid fa-skull-crossbones"></i> Database Mahasiswa/i</h1>
    <p>Created - <strong>M. Dwi Cahya Winantio</strong> – 2310010074</p>
  </div>

  <div class="card p-4">
    <div class="d-flex justify-content-between mb-3">
      <h4 class="text-danger"><i class="fa-solid fa-users"></i> Daftar Mahasiswa/i</h4>
      <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-success">
        <i class="fa-solid fa-plus"></i> Tambah Data
      </a>
    </div>

    <table class="table table-bordered table-dark align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>NIM</th>
          <th>Nama Mahasiswa/i</th>
          <th>Program Studi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($mahasiswa as $row): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $row->NIM; ?></td>
          <td><?= $row->nama_mhs; ?></td>
          <td><?= $row->nama_prodi; ?></td>
          <td>
            <a href="<?= site_url('mahasiswa/edit/' . $row->id_mahasiswa) ?>" class="btn btn-warning btn-sm">
              <i class="fa-solid fa-pen"></i> Edit
            </a>
            <a href="<?= site_url('mahasiswa/hapus/' . $row->id_mahasiswa) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
              <i class="fa-solid fa-trash"></i> Hapus
            </a>
            <a href="<?= site_url('mahasiswa/cetak') ?>" class="btn btn-info btn-sm">
              <i class="fa-solid fa-print"></i> Cetak
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>

  <footer class="text-center mt-4 text-secondary">© 2025 CodeIgniter x Bootstrap 🤘</footer>
</div>

<script>
  setTimeout(() => {
    document.getElementById("loadingScreen").style.opacity = "0";
    setTimeout(() => {
      document.getElementById("loadingScreen").style.display = "none";
    }, 300); 
  }, 1500); // 1500 ms = 1.5 detik
</script>

</script>

</body>
</html>

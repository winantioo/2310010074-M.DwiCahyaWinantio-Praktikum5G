
<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi CRUD - Avengers Theme</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">

<style>
    body {
        background: #0d1117;
        background-size: cover;
        color: #e6e6e6;
        font-family: 'Montserrat', sans-serif;
        overflow-x: hidden;
    }

    /* Loading Screen */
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
        animation: pulse 1.2s infinite alternate, spinGlow 3s linear infinite;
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

    .card {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.12);
        backdrop-filter: blur(6px);
        border-radius: 10px;
        transition: 0.3s;
    }
    .card:hover {
        box-shadow: 0 0 20px #c11d1d;
        transform: scale(1.02);
    }

    .btn-hero {
        background: #c11d1d;
        border: none;
        transition: 0.3s;
    }
    .btn-hero:hover {
        background: #8b0000;
        box-shadow: 0 0 15px #c11d1d;
    }
</style>

</head>
<body>

<!-- ✅ Loading Screen Pindahkan ke Sini -->
<div id="loadingScreen">
    <img src="<?php echo base_url('assets/img/avengers.png'); ?>">
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-avengers mb-4 shadow">
  <div class="container">
    <a class="navbar-brand text-white" style="font-size:28px;">
        CRUD PRODI
    </a>
    <div>
      <a href="<?php echo site_url('mahasiswa'); ?>" class="btn btn-dark btn-sm">Mahasiswa</a>
      <a href="<?php echo site_url('prodi'); ?>" class="btn btn-dark btn-sm">Prodi</a>
    </div>
  </div>
</nav>

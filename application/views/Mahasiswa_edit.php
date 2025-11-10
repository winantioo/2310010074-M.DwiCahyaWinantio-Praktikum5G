<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data Mahasiswa/i - Created by M. Dwi Cahya Winantio - 2310010074</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    /* === THEME: BLACK METAL EDIT === */
    body {
      background: radial-gradient(circle at top, #000, #1a0000, #0a0a0a);
      color: #f8f9fa;
      font-family: 'Cinzel Decorative', serif;
      letter-spacing: 0.5px;
      overflow-x: hidden;
      min-height: 100vh;
      position: relative;
    }

    .fire {
      position: absolute;
      inset: 0;
      background: url('https://i.ibb.co/tBsjzYZ/fire.gif') center/cover no-repeat;
      opacity: 0.15;
      z-index: 0;
      pointer-events: none;
    }

    .container {
      position: relative;
      z-index: 2;
    }

    .header {
      text-align: center;
      margin-bottom: 30px;
    }

    .header h1 {
      font-size: 2.2rem;
      text-transform: uppercase;
      font-weight: bold;
      color: #ff1c1c;
      text-shadow: 0 0 15px #ff0000, 0 0 30px #c70000, 0 0 50px #ff4d4d;
      animation: glow 2s infinite alternate;
    }

    @keyframes glow {
      from { text-shadow: 0 0 10px #ff0000, 0 0 20px #660000; }
      to { text-shadow: 0 0 25px #ff3333, 0 0 50px #990000; }
    }

    .header p {
      color: #b8b8b8;
      font-size: 0.95rem;
    }

    .card {
      background: rgba(20, 0, 0, 0.85);
      border: 2px solid #ff0000;
      border-radius: 12px;
      box-shadow: 0 0 25px rgba(255, 0, 0, 0.5);
      animation: fadeIn 1.5s ease-in;
    }

    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .form-label {
      color: #ff4d4d;
      font-weight: bold;
      text-shadow: 0 0 10px #660000;
    }

    .form-control {
      background-color: rgba(0, 0, 0, 0.7);
      color: #fff;
      border: 1px solid #ff0000;
    }

    .form-control:focus {
      background-color: rgba(25, 0, 0, 0.9);
      box-shadow: 0 0 15px #ff0000;
      border-color: #ff3333;
    }

    .btn-primary {
      background-color: #660000;
      border: 1px solid #ff0000;
      font-weight: bold;
      color: #fff;
      box-shadow: 0 0 15px rgba(255, 0, 0, 0.5);
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #990000;
      transform: scale(1.05);
    }

    footer {
      margin-top: 30px;
      text-align: center;
      color: #888;
      font-size: 0.9rem;
    }

    footer a {
      color: #ff3333;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }

    /* FIRE EFFECT FLOATING ICONS */
    .heroes {
      display: flex;
      justify-content: center;
      gap: 25px;
      margin-bottom: 25px;
      filter: drop-shadow(0 0 10px rgba(255, 0, 0, 0.7));
    }

    .heroes img {
      width: 70px;
      height: 70px;
      object-fit: contain;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
  </style>
</head>

<body>
  <div class="fire"></div>

  <div class="container py-5">
    <div class="header">
      <h1><i class="fa-solid fa-skull-crossbones"></i> Edit Data Mahasiswa/i</h1>
      <p>Created by <strong>M. Dwi Cahya Winantio</strong> – 2310010074</p>
    </div>

    <!-- Hero icons (metal edition) -->
    <div class="heroes">
      <img src="https://i.ibb.co/zS6XpmP/ironman.jpg" alt="Iron Man">
      <img src="https://i.ibb.co/Z2s4nm1/thor.jpg" alt="Thor">
      <img src="https://i.ibb.co/Z2sM4Xh/hulk.jpg" alt="Hulk">
    </div>

    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card p-4">
          <form action="<?php echo site_url('mahasiswa/perbaharui/' . $mahasiswa->id_mahasiswa) ?>" method="post">
            <div class="mb-3">
              <label for="nim" class="form-label"><i class="fa-solid fa-id-card"></i> NIM</label>
              <input type="text" class="form-control" id="nim" name="nim"
                value="<?php echo $mahasiswa->NIM ?>" required>
            </div>

            <div class="mb-3">
              <label for="nama_mhs" class="form-label"><i class="fa-solid fa-user"></i> Nama Mahasiswa</label>
              <input type="text" class="form-control" id="nama_mhs" name="nama_mhs"
                value="<?php echo $mahasiswa->nama_mhs ?>" required>
            </div>
  <div class="mb-3">
  <label for="nama_mhs" class="form-label"><i class="fa-solid fa-user"></i> Nama Mahasiswa</label>
  <input type="text" class="form-control" id="nama_mhs" name="nama_mhs"
    value="<?php echo $mahasiswa->nama_mhs ?>" required>
</div>

<!-- Tambahan Program Studi -->
<div class="mb-3">
  <label for="id_prodi" class="form-label"><i class="fa-solid fa-graduation-cap"></i> Program Studi</label>
  <select name="id_prodi" id="id_prodi" required class="form-control">
    <option value="">Pilih Program Studi</option>
    <?php foreach ($prodi as $ps) : ?>
      <option value="<?= $ps->id_prodi ?>" <?= ($mahasiswa->id_prodi == $ps->id_prodi) ? 'selected' : '' ?>>
        <?= $ps->nama_prodi ?>
      </option>
    <?php endforeach; ?>
  </select>
</div>

            <div class="text-center">
              <input type="submit" value="Perbaharui" class="btn btn-primary w-50">
            </div>
          </form>
        </div>
      </div>
    </div>

    <footer>
      <p>© 2025 <a href="#">\</a> | CodeIgniter x Bootstrap 🤘🔥</p>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

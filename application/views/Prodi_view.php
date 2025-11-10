<?php $this->load->view('header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Program Studi</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background: radial-gradient(circle at top, #000, #1a0000, #0a0a0a);
      color: #f8f9fa;
      font-family: 'Cinzel Decorative', serif;
      letter-spacing: 0.5px;
      overflow-x: hidden;
      min-height: 100vh;
    }

    .card {
      background: rgba(15, 15, 15, 0.9);
      border: 2px solid #ff0000;
      border-radius: 10px;
      box-shadow: 0 0 25px rgba(255, 0, 0, 0.5);
    }

    .header h1 {
      font-size: 2.2rem;
      text-transform: uppercase;
      font-weight: bold;
      color: #ff1c1c;
      text-shadow: 0 0 15px #ff0000;
    }

    th {
      background-color: #330000;
      color: #ff4d4d;
      text-align: center;
      border-bottom: 2px solid #ff0000;
      text-transform: uppercase;
    }

    td {
      text-align: center;
      color: #fff;
      background-color: rgba(20, 0, 0, 0.6);
    }

    table tbody tr:hover {
      background-color: rgba(255, 0, 0, 0.2);
      transition: 0.3s;
    }

    .btn {
      border-radius: 8px;
      font-weight: 600;
      color: #fff;
    }

    .btn-add {
      background-color: #660000;
      border: 1px solid #ff0000;
    }

    .btn-add:hover {
      background-color: #990000;
    }

    .fire {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('https://i.ibb.co/tBsjzYZ/fire.gif') center/cover no-repeat;
      opacity: 0.15;
      z-index: 0;
      pointer-events: none;
    }

    footer {
      margin-top: 25px;
      text-align: center;
      color: #888;
    }
  </style>
</head>

<body>
  <div class="fire"></div>

  <div class="container py-5 position-relative">

    <div class="header text-center mb-4">
      <h1><i class="fa-solid fa-fire"></i> Data Program Studi</h1>
      <p>Created by <strong>M. Dwi Cahya Winantio</strong> – 2310010074</p>
    </div>

    <div class="card p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-danger"><i class="fa-solid fa-school"></i> Daftar Prodi</h4>
        <a href="<?= site_url('prodi/tambah') ?>" class="btn btn-add">
          <i class="fa-solid fa-plus"></i> Tambah Prodi
        </a>
      </div>

      <table class="table table-dark table-bordered align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Kode Prodi</th>
            <th>Nama Prodi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($prodi as $p) : ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $p->kode_prodi ?></td>
            <td><?= $p->nama_prodi ?></td>
            <td>
              <a href="<?= site_url('prodi/edit/'.$p->id_prodi) ?>" class="btn btn-warning btn-sm">
                <i class="fa-solid fa-pen"></i> Edit
              </a>
              <a href="<?= site_url('prodi/hapus/'.$p->id_prodi) ?>" class="btn btn-danger btn-sm"
                onclick="return confirm('Hapus data ini?')">
                <i class="fa-solid fa-trash"></i> Hapus
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <footer>
      © 2025 CodeIgniter x Bootstrap 🤘
    </footer>

  </div>
</body>

</html>
<?php $this->load->view('footer'); ?>

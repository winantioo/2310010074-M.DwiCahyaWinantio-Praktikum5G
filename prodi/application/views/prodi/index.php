<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Daftar Program Studi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Local bootstrap (will import CDN inside file) -->
    <link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>">
  </head>
  <body>
    <div class="container mt-4">
      <h2 class="mb-3">Daftar Program Studi</h2>

      <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
      <?php endif; ?>

      <a href="<?php echo site_url('prodi/tambah'); ?>" class="btn btn-primary mb-3">+ Tambah Prodi</a>

      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th style="width:50px">No</th>
            <th>Kode Prodi</th>
            <th>Nama Prodi</th>
            <th style="width:160px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($prodi)): $no=1; foreach($prodi as $p): ?>
          <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $p->kode_prodi; ?></td>
            <td><?php echo $p->nama_prodi; ?></td>
            <td>
              <a href="<?php echo site_url('prodi/edit/'.$p->id_prodi); ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="<?php echo site_url('prodi/hapus/'.$p->id_prodi); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
          </tr>
          <?php endforeach; else: ?>
          <tr>
            <td colspan="4" class="text-center">Belum ada data</td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Optional JS: Bootstrap requires Popper + JS for some components; not strictly needed here -->
  </body>
</html>

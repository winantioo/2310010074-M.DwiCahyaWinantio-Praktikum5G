<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Edit Prodi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>">
  </head>
  <body>
    <div class="container mt-4">
      <h2>Edit Program Studi</h2>
      <form method="post" action="<?php echo site_url('prodi/update'); ?>">
        <input type="hidden" name="id_prodi" value="<?php echo $prodi->id_prodi; ?>">
        <div class="mb-3">
          <label class="form-label">Kode Prodi</label>
          <input type="text" name="kode_prodi" class="form-control" value="<?php echo $prodi->kode_prodi; ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Prodi</label>
          <input type="text" name="nama_prodi" class="form-control" value="<?php echo $prodi->nama_prodi; ?>" required>
        </div>
        <a href="<?php echo site_url('prodi'); ?>" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-success">Update</button>
      </form>
    </div>
  </body>
</html>

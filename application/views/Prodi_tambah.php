<?php $this->load->view('header'); ?>

<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Tambah Data Prodi</h4>
    </div>
    <div class="card-body">
        <form action="<?= site_url('prodi/simpan') ?>" method="post">
            <div class="mb-3">
                <label>Kode Prodi</label>
                <input type="text" name="kode_prodi" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nama Prodi</label>
                <input type="text" name="nama_prodi" class="form-control" required>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('prodi') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php $this->load->view('footer'); ?>

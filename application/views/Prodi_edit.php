<?php $this->load->view('header'); ?>

<div class="card shadow">
    <div class="card-header bg-warning">
        <h4 class="mb-0">Edit Data Prodi</h4>
    </div>
    <div class="card-body">
        <form action="<?= site_url('prodi/update/'.$prodi->id_prodi) ?>" method="post">
            <div class="mb-3">
                <label>Kode Prodi</label>
                <input type="text" name="kode_prodi" class="form-control" value="<?= $prodi->kode_prodi ?>" required>
            </div>

            <div class="mb-3">
                <label>Nama Prodi</label>
                <input type="text" name="nama_prodi" class="form-control" value="<?= $prodi->nama_prodi ?>" required>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="<?= site_url('prodi') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php $this->load->view('footer'); ?>

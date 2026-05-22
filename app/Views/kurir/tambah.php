<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<h2 class="fw-bold mb-4" 
    style="font-size: 50px; font-family: 'Amelia', cursive; margin-bottom: 25px;">
    Tambah Kurir
</h2>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success'); ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('kurir/simpan'); ?>" 
      method="post" enctype="multipart/form-data"
      class="p-4 mb-4 shadow-sm rounded bg-white">

    <div class="mb-3">
        <label>Nama Kurir</label>
        <input type="text" name="nama_kurir" class="form-control" placeholder="Masukkan nama kurir" required>
    </div>

    <div class="mb-3">
        <label>ID Kurir</label>
        <input type="text" name="id_kurir" class="form-control" placeholder="Masukkan ID kurir" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" placeholder="Masukkan alamat kurir" required>
    </div>

    <div class="mb-3">
        <label>Kendaraan</label>
        <input type="text" name="kendaraan" class="form-control" placeholder="Motor/Mobil/Truck" required>
    </div>

    <div class="mb-3">
        <label>Penempatan</label>
        <input type="text" name="penempatan" class="form-control" placeholder="Masukkan area penempatan" required>
    </div>

    <div class="mb-3">
        <label>Upload Foto Kurir</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-primary">Tambah Kurir</button>
    <a href="<?= base_url('dashboard'); ?>" class="btn btn-secondary">Batal</a>
</form>



<?= $this->endSection() ?>
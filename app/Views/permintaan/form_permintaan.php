<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<h1 class="mb-4" style="font-size: 50px; font-family: 'Amelia', cursive; margin-bottom: 25px;">Permintaan</h1>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="card" style="background:white; padding:35px; border-radius:25px; width:80%; box-shadow:0 2px 8px rgba(0,0,0,0.1);">

    <form action="/permintaan/simpan" method="post" enctype="multipart/form-data">

        <label>Cabang</label>
    <input type="text" name="cabang" class="form-control mb-3" placeholder="Masukkan Nama Cabang" required>

        <label>Produk</label>
        <input type="text" name="produk" class="form-control mb-3" placeholder="Masukkan Produk" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" class="form-control mb-3" placeholder="Masukkan Jumlah" required>

        <label>Catatan</label>
        <input type="text" name="catatan" class="form-control mb-3" placeholder="Masukkan Catatan (Optional)">

        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-3" required>

        <button type="submit" class="btn btn-primary" style="background-color:#2c3e91; color:white; border-radius:8px; padding:10px 25px;">Kirim</button>
    </form>
</div>

<?= $this->endSection() ?>
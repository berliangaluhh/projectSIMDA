<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<style>
    * { font-family: 'Poppins', sans-serif; margin:0; padding:0; }

    body { background: #e3eef5; }

    h1 {
        font-size: 40px;
        font-weight: 700;
        margin-bottom: 30px;
    }

    .card {
        background: white;
        padding: 35px;
        border-radius: 25px;
        width: 80%;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        display: block;
    }

    input {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-bottom: 18px;
    }

    button {
        background: #294c8f;
        padding: 10px 25px;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 15px;
        cursor: pointer;
    }

    button:hover {
        background: #1d3a70;
    }

    .success {
        background: #c8f7c5;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        color: #256029;
        border-left: 5px solid #2e7d32;
    }
</style>

<h1>Penerimaan</h1>

<?php if(session()->getFlashdata('success')): ?>
    <div class="success"><?= session()->getFlashdata('success'); ?></div>
<?php endif; ?>

<div class="card">
    <h2 style="margin-bottom: 20px;">Validasi Stok</h2>

    <form action="<?= base_url('/penerimaan/simpan') ?>" method="post">

        <label>Nama Kurir</label>
        <input type="text" name="nama_kurir" required>

        <label>ID Kurir</label>
        <input type="text" name="id_kurir" required>

        <label>Alamat Kurir</label>
        <input type="text" name="alamat_kurir" required>

        <label>Kendaraan</label>
        <input type="text" name="kendaraan" required>

        <button type="submit">Kirim</button>

    </form>
</div>

<?= $this->endSection() ?>

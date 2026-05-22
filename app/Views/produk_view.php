<?= $this->extend('layout/sidebar') ?>

<?= $this->section('content') ?>

<style>

    .produk-title {
        font-size: 45px;
        font-family: 'Amelia', cursive;
        margin-bottom: 25px;
    }

    /* Search box */
    .search-box {
        display: flex;
        align-items: center;
        background-color: #ADD8E6;
        border-radius: 10px;
        padding: 5px 10px;
        margin-bottom: 30px;
        width: 100%;
        border: 2px solid #ffffffff;
    }

    .search-box input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 15px;
        width: 100%;
        color: #000;
    }

    .search-box button {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 20px;
        color: #5799cf;
    }

    /* Produk grid */
    .produk-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .produk-card {
        display: flex;
        align-items: center;
        background: white;
        padding: 18px 22px;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .produk-card img {
        width: 70px;
        margin-right: 15px;
    }

    .produk-card h4 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #000;
    }

    .produk-card p {
        margin: 4px 0;
        font-size: 14px;
        color: #333;
    }

    .star {
        color: #233e8b;
        font-weight: bold;
        margin-right: 5px;
    }

    /* tombol tambah */
    .btn-add-produk {
        display:inline-block;
        background:#233e8b;
        color:white;
        padding:10px 50px;
        border-radius:8px;
        text-decoration:none;
        font-size:14px;
        margin-bottom:15px;
    }
</style>


<div class="produk-title">Produk</div>

<?php if(session()->getFlashdata('success')): ?>
    <div style="padding:10px;background:#d6ffe1;border:1px solid #6ecb84;margin-bottom:15px;color:#1d7d46;">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>


<div class="search-box">
    <form action="<?= base_url('produk') ?>" method="get" style="display:flex;width:100%;">
        <input type="text" name="keyword" placeholder="Cari Produk" value="<?= esc($keyword ?? '') ?>">
        <button type="submit"><svg width="20" height="20" viewBox="0 0 24 24" fill="none">
    <circle cx="10" cy="10" r="6" stroke="#2c3e91" stroke-width="2"/>
    <line x1="15" y1="15" x2="20" y2="20" stroke="#2c3e91" stroke-width="2"/>
</svg>
</button>
    </form>
</div>


<div class="produk-container">
    <?php foreach ($produk as $p): ?>
        <div class="produk-card">
            <img src="<?= base_url('raw/' . $p['gambar']) ?>" alt="<?= esc($p['nama_produk']) ?>">
            <div>
                <h4><span class="star">☆</span><?= esc($p['nama_produk']) ?></h4>
                <p>Uk : <?= esc($p['uk_produk']) ?></p>
                <p>Harga : Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if(empty($produk)): ?>
    <p style="text-align:center;margin-top:20px;color:#555;">Produk tidak ditemukan</p>
<?php endif; ?>

<br><br>

<?php if (session()->get('role') === 'kepala_karyawan_pusat'): ?>
    <a href="<?= base_url('produk/tambah') ?>" class="btn-add-produk">Tambah Produk</a>
<?php endif; ?>

<?= $this->endSection() ?>
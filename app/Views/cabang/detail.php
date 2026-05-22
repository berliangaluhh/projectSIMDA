<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<h2 class="fw-bold mb-4" 
    style="font-size: 50px; font-family: 'Amelia', cursive; margin-bottom: 25px;">
    Detail Cabang
</h2>

<?php
$bulanList = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];


$bulanDipilih = $_GET['bulan'] ?? date('n');


$dataStok = [
    "3" => [
        ["tanggal" => "01/03/2024", "produk" => "Air Mineral Gelas", "masuk" => 30, "keluar" => 10, "sisa" => 120],
        ["tanggal" => "20/03/2024", "produk" => "Air Mineral Galon", "masuk" => 0,  "keluar" => 5, "sisa" => 285],
    ]
];

$dataTampil = $dataStok[$bulanDipilih] ?? [];
?>

<style>
    .table {
        background: white;
        border-radius: 10px !important; 
        overflow: hidden; 
    }

    .table th, .table td {
        text-align: center !important;
        vertical-align: middle;
        font-family: Arial, sans-serif;
        font-size: 15px;
    }

    .label-text {
        font-weight: 600;
        font-size: 15px;
        font-family: Arial, sans-serif;
    }

    .form-control, .form-select {
        font-family: Arial, sans-serif;
        font-size: 15px;
        font-weight: 600;
    }

    .text-no-data {
        font-family: Arial, sans-serif;
        font-size: 15px;
        font-weight: 600;
        color: red !important;
    }

    .btn-back {
        background: #2D4081;
        color: white;
        padding: 10px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        font-family: Arial, sans-serif;
    }

    .btn-back:hover {
        background: #1f2d60;
    }
</style>

<div class="row mb-4">

    <!-- CABANG -->
    <div class="col-md-3 d-flex align-items-center">
        <div class="form-control text-center" style="background:white; font-weight:600;">
            <?= esc($cabang['nama_cabang']) ?>
        </div>
    </div>

    <!-- BULAN -->
    <div class="col-md-3 d-flex align-items-center">
        <span class="label-text me-2">Bulan:</span>
        <form method="get" class="flex-grow-1">
            <select class="form-select" name="bulan" onchange="this.form.submit()">
                <?php foreach ($bulanList as $num => $nama): ?>
                    <option value="<?= $num ?>" <?= ($bulanDipilih == $num) ? 'selected' : '' ?>>
                        <?= $nama ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

</div>


<table class="table table-bordered text-center align-middle">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Sisa Stok</th>
        </tr>
    </thead>
    <tbody>

        <?php if (empty($dataTampil)): ?>
            <tr>
                <td colspan="5" class="text-no-data">
                    Tidak ada data
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($dataTampil as $row): ?>
                <tr>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['produk'] ?></td>
                    <td><?= $row['masuk'] ?></td>
                    <td><?= $row['keluar'] ?></td>
                    <td><?= $row['sisa'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

    </tbody>
</table>

<br><a href="/cabang" class="btn-back mt-3">Kembali</a>

<?= $this->endSection() ?>
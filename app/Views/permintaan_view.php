<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>
<?php 
    // Ambil role dari data yang dikirim controller
    // Pastikan di controller sudah ada: $data['role'] = session()->get('role');
    $role = $role ?? '';

    // Jika bukan kepala karyawan pusat → kolom disembunyikan (tanpa garis)
    $hideKolom = ($role !== 'kepala_karyawan_pusat') ? 'd-none' : '';
?>
<style>
    .d-none {
        display: none !important;
    }
    .judul {
        font-size: 50px; 
        font-family: 'Amelia', cursive; 
        margin-bottom: 25px;
    }

    .card {
        border-radius: 15px !important;
        padding: 25px;
        background: #ffffff;
    }

    table {
        border-radius: 15px;
        overflow: hidden;
        background: white !important;
    }

    thead {
        background: #eaf6fc !important;
        font-weight: 600;
    }

    thead th {
        padding: 14px;
        font-size: 15px;
        text-align: center;
    }

    tbody td {
        padding: 12px;
        vertical-align: middle !important;
        text-align: center;
    }

    tbody tr:hover {
        background: #f4fbff !important;
    }

    .btn-aksi {
        background-color: #2c3e91;
        color: #fff;
        border-radius: 8px;
        padding: 6px 18px;
        font-size: 14px;
        border: none;
        text-decoration: none;
    }

    .btn-aksi:hover {
        background-color: #1b2a74;
        color: white;
    }

    .btn-ajukan {
        background-color: #2c3e91;
        color: #fff;
        border-radius: 12px;
        padding: 12px 28px;
        border: none;
        font-size: 16px;
        font-weight: 500;
    }

    .btn-ajukan:hover {
        background-color: #1d2d7a;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        font-size: 14px;
        display: inline-block;
    }
</style>

<h2 class="judul">Daftar Permintaan</h2>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="card mt-4">

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Cabang</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Catatan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th class="<?= $hideKolom ?>">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($permintaan as $p): ?>
            <?php 
                $status = strtolower($p['status']);
                $color = "#007bff"; // Default Menunggu

                if ($status === "disetujui") $color = "#28a745";
                if ($status === "ditolak") $color = "#dc3545";
            ?>
            <tr>
                <td><?= esc($p['cabang']) ?></td>
                <td><?= esc($p['produk']) ?></td>
                <td><?= esc($p['jumlah']) ?></td>
                <td><?= esc($p['catatan']) ?></td>
                <td><?= esc($p['tanggal']) ?></td>

                <td>
                    <span class="status-badge" style="background: <?= $color ?>;">
                        <?= ucfirst($p['status']) ?>
                    </span>
                </td>
                <?php if (session()->get('role') === 'kepala_karyawan_pusat'): ?>
                    <td>
                    <a href="/permintaan/validasi/<?= $p['id_permintaan'] ?>" class="btn-aksi <?= $hideKolom ?>">Aksi</a>
                    </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-center mt-3">
        <button class="btn-ajukan" onclick="window.location.href='/permintaanform'">
            Ajukan Permintaan Produk
        </button>
    </div>

</div>

<?= $this->endSection() ?>
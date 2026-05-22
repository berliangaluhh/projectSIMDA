cabang/index.php

<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<style>
    body {
        background-color: #ADD8E6;
        font-family: 'Poppins', sans-serif;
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

    /* ==================== SEARCH BAR ==================== */
    .search-container {
        width: 100%;
        background: #ADD8E6;
        border: 2px solid #ffffffff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        padding: 6px 14px;
        margin-bottom: 20px;
    }

    .search-container input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 15px;
        color: #004563;
    }

    .search-container button {
        background: transparent;
        border: none;
        cursor: pointer;
        font-size: 18px;
        padding: 0 4px;
        color: #346ebc;
        transition: 0.2s;
    }

    .search-container button:hover {
        transform: scale(1.15);
        color: #214a88;
    }

    /* ==================== TABEL ==================== */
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
</style>

<h2 class="judul">Cabang</h2>

    <form method="get" action="" class="search-container">
        <input type="text" name="keyword" placeholder="Cari Cabang"
            value="<?= esc($_GET['keyword'] ?? '') ?>">
        <button type="submit"><svg width="20" height="20" viewBox="0 0 24 24" fill="none">
    <circle cx="10" cy="10" r="6" stroke="#2c3e91" stroke-width="2"/>
    <line x1="15" y1="15" x2="20" y2="20" stroke="#2c3e91" stroke-width="2"/>
</svg>
</button>
    </form>
    
<div class="card mt-4">

    <table class="table table-bordered mt-2">
        <thead>
            <tr>
                <th>Nama Cabang</th>
                <th>Alamat</th>
                <th>Jumlah Karyawan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($cabang)): ?>
                <?php foreach ($cabang as $c): ?>
                    <tr>
                        <td><?= esc($c['nama_cabang']) ?></td>
                        <td><?= esc($c['alamat']) ?></td>
                        <td><?= esc($c['jumlah_karyawan']) ?></td>
                        <td>
                            <a href="/cabang/detail/<?= $c['id_cabang'] ?>" class="btn-aksi">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Tidak ada data cabang.</td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>

    <div class="text-center mt-3">
        <a href="/dashboard" class="btn-aksi" style="padding:10px 25px;border-radius:12px;">
            Kembali ke Menu Utama
        </a>
    </div>

</div>

<?= $this->endSection() ?>
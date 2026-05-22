<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<style>
    table {
        width: 100%;
        background: white;
        border-collapse: collapse;
        border: 1px solid #dcdcdc;
        border-radius: 12px !important;
        overflow: hidden;
        padding: 25px;
    }

    th {
        white-space: nowrap; 
        text-align: center;
    }
</style>

<h2 class="fw-bold mb-4" 
    style="font-size: 50px; font-family: 'Amelia', cursive; margin-bottom: 25px;">
    Kurir
</h2>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success'); ?>
    </div>
<?php endif; ?>

<a href="<?= base_url('kurir/tambah'); ?>" 
   class="btn mb-3"
   style="
        background-color: #2d4081; 
        color: white; 
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
   ">
    Tambah Kurir
</a>


<table class="table table-bordered">
    <thead>
        <tr>
            <th>Foto Kurir</th> 
            <th>Nama Kurir</th>
            <th>ID Kurir</th>
            <th>Alamat</th>
            <th>Kendaraan</th>
            <th>Penempatan</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($kurir)): ?>
            <?php foreach ($kurir as $row): ?>
                <tr>
                    <td>
                        <?php if (!empty($row['foto'])): ?>
                            <img src="<?= base_url('uploads/kurir/' . $row['foto']); ?>" 
                                 width="125" height="150" 
                                 style="object-fit: cover; border-radius: 6px;">
                        <?php else: ?>
                            <span class="text-muted">Tidak ada foto</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['nama_kurir']; ?></td>
                    <td><?= $row['id_kurir']; ?></td>
                    <td><?= $row['alamat']; ?></td>
                    <td><?= $row['kendaraan']; ?></td>
                    <td><?= $row['penempatan']; ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">Belum ada data kurir.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<a href="<?= base_url('dashboard'); ?>" class="btn btn-secondary mt-3">
    Kembali Ke Halaman Utama
</a>

<?= $this->endSection() ?>
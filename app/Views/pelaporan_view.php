<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<h2 class="judul fw-bold" style="font-size: 50px; font-family: 'Amelia', cursive; margin-bottom: 25px;">
    Pelaporan
</h2>

<div class="card mt-4" style="border-radius:25px; padding:25px;">
    <h4 class="fw-bold">Daftar Stok Produk Pusat</h4>

    <!-- Flashdata success -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success mt-2">
            <?= session()->getFlashdata('success'); ?>
        </div>
    <?php endif; ?>

    <div class="mt-3 mb-2">
        <a href="<?= base_url('/dashboard/produk') ?>" class="btn btn-primary" style="background-color:#2c3e91; color:white; border-radius:8px;">
            Lihat Detail Produk
        </a>
    </div>

    <table class="table table-striped align-middle mt-3">
        <thead class="table-light">
            <tr>
                <th>Produk</th>
                <th>Stok</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pelaporan as $p): ?>
            <tr>
                <td><?= esc($p['nama_produk']) ?></td>
                <td><?= esc($p['stok']) ?></td>
                <td><?= esc($p['masuk']) ?></td>
                <td><?= esc($p['keluar']) ?></td>
                <td>
                    <a href="<?= base_url('/pelaporan/edit/'.$p['id_pelaporan']) ?>" 
                       class="btn btn-sm" 
                       style="background-color:#2c3e91; color:white;">
                       Edit
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php if (session()->get('role') === 'kepala_karyawan_cabang'): ?>
    <a href="<?= base_url('/permintaanform') ?>" class="btn-ajukan" style="background-color:#2c3e91; color:#fff; border-radius:10px; padding:10px 0; width:250px; text-align:center; display:inline-block; text-decoration:none;">Ajukan Permintaan Produk</a>
<?php endif; ?>
</div>

<?= $this->endSection() ?>
<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<style>
    .judul {
        font-size: 40px; 
        font-weight: bold;
        margin-bottom: 25px;
    }

    .card {
        border-radius: 15px !important;
        padding: 25px;
        background: #ffffff;
    }

    label {
        font-weight: 600;
        margin-top: 15px;
    }

    .input-box {
        width: 100%;
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #ccc;
        margin-top: 8px;
    }

    .btn-submit {
        margin-top: 20px;
        background-color: #2c3e91;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 25px;
    }

    .btn-submit:hover {
        background-color: #1b2a74;
    }

    .alert-success {
        margin-top: 10px;
        padding: 10px;
        border-radius: 10px;
        background: #daf5dc;
        color:#2e6140;
    }
</style>

<h1 class="mb-4" style="font-size: 50px; font-family: 'Amelia', cursive; margin-bottom: 25px;">
    Validasi Permintaan
</h1>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<div class="card">

    <p><strong>Cabang:</strong> <?= esc($permintaan['cabang']) ?></p>
    <p><strong>Produk:</strong> <?= esc($permintaan['produk']) ?></p>
    <p><strong>Jumlah Diminta:</strong> <?= esc($permintaan['jumlah']) ?></p>

    <form action="/permintaan/simpanValidasi" method="post">
        
        <input type="hidden" name="id_permintaan" value="<?= $permintaan['id_permintaan'] ?>">

        <label>Status Validasi</label>
        <select name="status" class="input-box" required>
            <option value="menunggu" <?= $permintaan['status'] == 'menunggu' ? 'selected' : '' ?>>
                Menunggu
            </option>
            <option value="disetujui" <?= $permintaan['status'] == 'disetujui' ? 'selected' : '' ?>>
                Setujui Permintaan
            </option>
            <option value="ditolak" <?= $permintaan['status'] == 'ditolak' ? 'selected' : '' ?>>
                Tolak Permintaan
            </option>
        </select>

        <label>Catatan (optional)</label>
        <textarea name="catatan" rows="3" class="input-box"><?= esc($permintaan['catatan']) ?></textarea>

        <button type="submit" class="btn-submit">Simpan Validasi</button>
    </form>
</div>


<?php if (isset($permintaan) && $permintaan['status'] === 'disetujui'): ?>

    <br>

    <?php if (empty($assigned)): ?>
        
        <div class="card">
            <h3>Pilih Kurir</h3>
            <form action="/permintaan/simpanKurir" method="post">
                <input type="hidden" name="id_permintaan" value="<?= $permintaan['id_permintaan'] ?>">

                <label>Kurir</label>
                <select name="id_kurir" class="input-box" required>
                    <option value="">-- Pilih Kurir --</option>
                    <?php if (!empty($kurir)): ?>
                        <?php foreach ($kurir as $k): ?>
                            <option value="<?= $k['id_kurir']; ?>">
                                <?= $k['nama_kurir']; ?> - <?= $k['kendaraan']; ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Tidak ada data kurir</option>
                    <?php endif; ?>
                </select>

                <button type="submit" class="btn-submit">Simpan Penugasan</button>
            </form>
        </div>

    <?php else: ?>

        <div class="card">
            <h3>Kurir Sudah Ditugaskan</h3>
            <p><strong>Nama Kurir:</strong> <?= esc($assigned['nama_kurir']); ?></p>
            <p><strong>Kendaraan:</strong> <?= esc($assigned['kendaraan']); ?></p>
            <p><strong>Status Pengiriman:</strong> <?= esc($assigned['status_pengiriman']); ?></p>
        </div>

    <?php endif; ?>

<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->extend('layout/sidebar'); ?>
<?= $this->section('content'); ?>

<style>
    body {
        font-family: 'Poppins', sans-serif;
    }

    .box-card {
        border-radius: 15px !important;
        padding: 25px;
        background: #ffffff;
    }

    h1 {
        font-size: 50px;
        font-family: 'Amelia', cursive;
        margin-bottom: 20px;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .form-control, .form-select {
        padding: 12px;
        border-radius: 10px;
    }

    .btn-submit {
        padding: 12px 26px;
        background: #1a3d7c;
        color: white;
        border-radius: 12px;
        border: none;
    }

    .btn-secondary {
        padding: 12px 26px;
        border-radius: 12px;
    }

</style>

<h1 >Verifikasi</h1>

<div class="box-card">
    <form action="<?= base_url('progress/update'); ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $progress['id']; ?>">
        <input type="hidden" name="id_permintaan" value="<?= $progress['id_permintaan']; ?>">

        <!-- CABANG -->
        <div class="mb-3">
            <label>Nama Cabang</label>
            <input type="text" class="form-control" value="<?= $permintaan['cabang']; ?>" readonly>
        </div>

        <!-- ID PERMINTAAN -->
        <div class="mb-3">
            <label>ID Permintaan</label>
            <input type="text" class="form-control" value="<?= $progress['id_permintaan']; ?>" readonly>
        </div>

        <!-- KURIR -->
        <div class="mb-3">
            <label>Nama Kurir</label>
            <select name="id_kurir" class="form-select" required>
                <option value="">-- Pilih Kurir --</option>
                <?php foreach($kurir as $k): ?>
                    <option value="<?= $k['id_kurir']; ?>"
                        <?= $progress['nama_kurir'] == $k['nama_kurir'] ? 'selected' : '' ?>>
                        <?= $k['nama_kurir']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- KENDARAAN -->
        <div class="mb-3">
            <label>Kendaraan</label>
            <input type="text" class="form-control" value="<?= $progress['kendaraan']; ?>" readonly>
        </div>

        <!-- STATUS -->
        <div class="mb-3">
            <label>Status Pengiriman</label>
            <select name="status_pengiriman" class="form-select" required>
                <option value="Menunggu Pickup" <?= $progress['status_pengiriman']=='Menunggu Pickup'?'selected':''; ?>>Menunggu Pickup</option>
                <option value="Dalam Perjalanan" <?= $progress['status_pengiriman']=='Dalam Perjalanan'?'selected':''; ?>>Dalam Perjalanan</option>
                <option value="Terkirim" <?= $progress['status_pengiriman']=='Terkirim'?'selected':''; ?>>Terkirim</option>
            </select>
        </div>

        <!-- UPLOAD FOTO -->
        <?php if($progress['status_pengiriman'] == 'Terkirim'): ?>
        <div class="mb-3">
            <label class="form-label">Upload Bukti Pengiriman</label>
            <input type="file" name="bukti_pengiriman" class="form-control" accept="image/*">
        </div>
        <?php endif; ?>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-submit">Simpan</button>
            <a href="<?= base_url('progress'); ?>" class="btn btn-secondary">Kembali</a>
        </div>

    </form>
</div>

<?= $this->endSection(); ?>

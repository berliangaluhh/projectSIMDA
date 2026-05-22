<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<h2 style="font-size:45px; font-family:'Amelia'; margin-bottom:25px;">Edit Data Stok</h2>

<div class="card" style="padding:25px; border-radius:20px; width:500px;">
    <form action="<?= base_url('/pelaporan/update/'.$id) ?>" method="post">

        <div class="mb-3">
            <label class="fw-bold">Nama Produk</label>
            <input type="text" class="form-control" value="<?= esc($data['nama_produk']) ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="fw-bold">Stok</label>
            <input type="number" name="stok" class="form-control" 
                   value="<?= esc($data['stok']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="fw-bold">Masuk</label>
            <input type="number" name="masuk" class="form-control" 
                   value="<?= esc($data['masuk']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="fw-bold">Keluar</label>
            <input type="number" name="keluar" class="form-control" 
                   value="<?= esc($data['keluar']) ?>" required>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('/pelaporan') ?>" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

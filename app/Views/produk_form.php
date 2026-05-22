<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<div class="container">
    <h1 class="produk-title">Tambah Produk</h1>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="success"><?= session()->getFlashdata('success'); ?></div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('errors')): ?>
        <div class="error-box">
            <?php foreach(session()->getFlashdata('errors') as $err): ?>
                <p><?= $err ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form action="/produk/simpan" method="post" enctype="multipart/form-data">
            
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" placeholder="Masukkan nama produk" required>

            <label>Ukuran Produk</label>
            <input type="text" name="uk_produk" placeholder="Masukkan ukuran produk" required>

            <label>Harga Produk</label>
            <input type="number" name="harga" placeholder="Masukkan harga produk" required>

            <label>Upload Gambar Produk</label>
            <input type="file" name="gambar" required>

            <br><br>

            <button type="submit" class="btn btn-primary">Tambah Produk</button>
            <a href="/produk" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>

<style>
    .produk-title {
        font-size: 45px;
        font-family: 'Amelia', cursive;
        margin-bottom: 25px;
    }
    .card {
        background: white;
        padding: 35px;
        border-radius: 25px;
        width: 80%;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-top: 25px;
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

    .btn {
        padding: 10px 25px;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
        border: none;
    }

    .btn-primary {
        background: #294c8f;
        color: white;
    }
    .btn-primary:hover {
        background: #1d3a70;
    }

    .btn-light {
        background: #ffffff;
        border: 1px solid #ccc;
        text-decoration: none;
        padding: 10px 25px;
    }

    .success {
        background: #c8f7c5;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        color: #256029;
        border-left: 5px solid #2e7d32;
    }

    .error-box {
        background: #ffddd6;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        color: #7d1e1e;
        border-left: 5px solid #b71c1c;
    }
</style>

<?= $this->endSection() ?>

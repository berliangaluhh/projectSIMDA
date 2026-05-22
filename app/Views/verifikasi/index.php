<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Kurir</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }

        body { background: #e3eef5; }
        .container { display: flex; }

        /* SIDEBAR */
        .sidebar {
            width: 200px;
            background: white;
            padding: 20px 0;
            min-height: 100vh;
            border-right: 1px solid #cfd8dc;
        }

        .menu-item {
            padding: 12px 20px;
            cursor: pointer;
            font-size: 15px;
            color: #333;
        }

        .menu-item.active { background: #d9ebf5; font-weight: 600; }
        .menu-item:hover { background: #eef6fb; }

        /* MAIN */
        .main { flex: 1; padding: 40px; }
        h1 { font-size: 40px; font-weight: 700; margin-bottom: 30px; }

        .card {
            background: white;
            padding: 35px;
            border-radius: 25px;
            width: 80%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        label { font-weight: 600; margin-bottom: 6px; display: block; }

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

        .btn-primary:hover { background: #1d3a70; }

        .btn-light {
            background: #ffffff;
            border: 1px solid #ccc;
        }

        .success {
            background: #c8f7c5;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #256029;
            border-left: 5px solid #2e7d32;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="menu-item">Produk</div>
        <div class="menu-item">Pelaporan</div>
        <div class="menu-item">Permintaan</div>
        <div class="menu-item">Penerimaan</div>
        <div class="menu-item active">Progress</div>
        <div class="menu-item">Cabang</div>
    </div>

    <!-- Main -->
    <div class="main">

        <h1>Verifikasi</h1>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="success"><?= session()->getFlashdata('success'); ?></div>
        <?php endif; ?>

        <div class="card">
            <h2 style="margin-bottom: 20px;">Verifikasi Permintaan</h2>

            <form action="/verifikasi/simpan" method="post" enctype="multipart/form-data">

                <label>Nama Cabang</label>
                <input type="text" name="nama_cabang" placeholder="Masukkan Nama Cabang" required>

                <label>ID Permintaan</label>
                <input type="number" name="id_permintaan" placeholder="Masukkan ID Permintaan" required>

                <label>Nama Kurir</label>
                <input type="text" name="nama_kurir" placeholder="Masukkan Nama Kurir" required>

                <label>Kendaraan</label>
                <input type="text" name="kendaraan" placeholder="Masukkan Kendaraan" required>

                <label>Status Pengiriman</label>
                <input type="text" name="status_pengiriman" placeholder="Masukkan Status Pengiriman" required>

                <label>Upload Bukti</label>
                <input type="file" name="bukti" accept="image/*">

                <br><br>

                <button type="submit" class="btn btn-primary">Tambah</button>
                <button type="button" class="btn btn-light">Upload Bukti</button>

            </form>
        </div>

    </div>
</div>

</body>
</html>

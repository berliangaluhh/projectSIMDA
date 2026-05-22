<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
        position: relative;
        min-height: 100vh;
        font-family: 'Poppins', sans-serif;
        background: url('<?= base_url("raw/bg 1.png"); ?>') no-repeat center 30% / cover;
        }

        /* Tambahkan overlay transparan */
        body::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(255, 255, 255, 0.4); /* putih transparan */
        z-index: -1;
        }

        
        .register-box {
            background: rgba(255,255,255,0.9);
            border-radius: 15px;
            padding: 40px;
            max-width: 400px;
            margin: 100px auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .btn-primary { background-color: #2b3e8a; border: none; }
    </style>
</head>
<body>

<div class="register-box text-center">
    <img src="<?= base_url('raw/darkah.png') ?>" alt="Logo" width="60">
     <h4 class="fw-bold mt-3 mb-4">Daftar Akun</h4>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('/registerPost') ?>" method="post">
        <input type="text" name="nama_cabang" class="form-control mb-3" placeholder="Nama Cabang" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Kata Sandi" required>

        <select name="role" class="form-control mb-3" required>
            <option value="manager_pusat">Manager Pusat</option>
            <option value="kepala_karyawan_pusat">Kepala Karyawan Pusat</option>
            <option value="manager_cabang">Manager Cabang</option>
            <option value="kepala_karyawan_cabang">Kepala Karyawan Cabang</option>
            <option value="kurir">Kurir</option>
        </select>

        <button type="submit" class="btn btn-primary w-100">Daftar</button>
    </form>

    <p class="mt-3 text-center">
        Sudah punya akun? <a href="<?= base_url('/login') ?>">Masuk di sini</a>
    </p>
</div>

</body>
</html>

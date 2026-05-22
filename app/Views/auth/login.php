<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
            background-color: rgba(255, 255, 255, 0.4);
            /* putih transparan */
            z-index: -1;
        }


        .login-box {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 40px;
            max-width: 400px;
            margin: 100px auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .btn-primary {
            background-color: #2b3e8a;
            border: none;
        }
        a {
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="login-box text-center">
        <img src="<?= base_url('raw/darkah.png') ?>" alt="Logo" width="60">
        <h4 class="fw-bold mt-3 mb-4">Masuk ke Akun</h4>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/loginPost') ?>" method="post">
            <input type="text" name="nama_cabang" class="form-control mb-3" placeholder="Nama Cabang" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Kata Sandi" required>
            <button type="submit" class="btn btn-primary w-100"><a
                    href="<?= base_url('/dashboard') ?>" style="color: #ffffff;">Masuk</a></button>
        </form>


        <p class="mt-3"><a href="<?= base_url('/lupa_sandi') ?>">Lupa Sandi?</a></p>
        <p class="mt-2">Belum punya akun? <a href="<?= base_url('/register') ?>">Klik untuk daftar</a></p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?= $this->endSection(); ?>

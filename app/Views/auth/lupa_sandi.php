<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Sandi - SIMDA AJIB</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url('<?= base_url("raw/bg 1.png"); ?>') no-repeat center 30% / cover;
            color: #2d4081;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            position: relative;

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

        h2 {
            color: #2d4081;
            font-size: 26px;
            margin-bottom: 10px;
            font-weight: 700;
            text-align: center;
        }

        p.info {
            text-align: center;
            font-size: 15px;
            margin-bottom: 25px;
            color: #444;
            max-width: 400px;
            line-height: 1.6;
        }

        .contact-box {
            background: #ffffff;
            padding: 25px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 350px;
            text-align: left;
        }

        .contact-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px dashed #dcdcdc;
            padding-bottom: 6px;
        }

        .contact-row .label {
            font-weight: 600;
            color: #2d4081;
            font-size: 15px;
            width: 100px;
        }

        .contact-row .value {
            text-align: right;
            flex: 1;
            color: #2d4081;
            font-size: 15px;
        }

        .contact-row a {
            color: #2d4081;
            text-decoration: none;
        }

        .contact-row a:hover {
            text-decoration: underline;
        }

        .back-button {
            text-align: center;
            margin-top: 20px;
        }

        .btn-back {
            display: inline-block;
            background-color: #2d4081;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-back:hover {
            background-color: #1f2f68;
        }
    </style>
</head>
<body>

    <h2>Lupa Kata Sandi?</h2>
    <p class="info">
        Jika Anda lupa kata sandi akun SIMDA AJIB, silakan hubungi admin di bawah ini untuk membantu melakukan reset atau pemulihan akun Anda.
    </p>

    <div class="contact-box">
        <div class="contact-row">
            <span class="label">Admin</span>
            <span class="value">Bapak Andi</span>
        </div>
        <div class="contact-row">
            <span class="label">WhatsApp</span>
            <span class="value">
                <a href="https://wa.me/6281234567890" target="_blank">+62 812-3456-7890</a>
            </span>
        </div>
        <div class="contact-row">
            <span class="label">Email</span>
            <span class="value">
                <a href="mailto:admin@simdaajib.com">admin@simdaajib.com</a>
            </span>
        </div>

        <div class="back-button">
            <a href="<?= base_url('/login') ?>" class="btn-back">Kembali ke Halaman Utama</a>
        </div>
    </div>

</body>
</html>

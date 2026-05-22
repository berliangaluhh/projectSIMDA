<?php

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMDA AJIB</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: white url('../raw/bg 1.png') no-repeat center center / cover;
    }

    header {
        background-color: #2d4081;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
    }

    header .logo {
        display: flex;
        align-items: center;
        font-weight: bold;
        font-size: 22px;
        letter-spacing: 1px;
    }

    header .logo img {
        height: 42px;
        margin-right: 10px;
    }

    header nav a {
        background-color: #2d4081;   
        color: white;                
        text-decoration: none;
        margin-left: 15px;
        padding: 8px 18px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    header nav a:hover {
        background-color: white;     
        color: #2d4081;             
    }

    .hero {
        background: url('<?= base_url("raw/bg 1.png"); ?>') no-repeat center 30%/cover;
        height: 90vh;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 80px;
        position: relative;
    }

    .hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.5);
    }

    .hero-content {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .hero-text {
        max-width: 600px;
        z-index: 2;
    }

    .hero-text h2 {
        font-size: 18px;
        color: #2d4081;
        margin-bottom: 10px;
        font-weight: 600;
        font-style: italic;
    }

    .hero-text h1 {
    font-size: 100px;
    font-weight: 700;
    font-family: 'Amelia', sans-serif;
    color: #2d4081;
    letter-spacing: 3px;
    line-height: 1;
}

    .hero-text p {
        font-size: 18px;
        color: #2d4081;
        margin-top: 15px;
        font-weight: 500;
    }

    .hero-text a {
        display: inline-block;
        margin-top: 80px;
        background-color: white;
        color: #2d4081;
        padding: 12px 32px;
        border-radius: 10px;
        box-shadow: 2px 3px 6px rgba(0, 0, 0, 0.25);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .hero-text a:hover {
        background-color: #2d4081;
        color: #fff;
    }

    .hero-image {
        z-index: 2;
    }

    .hero-image img {
        max-width: 420px;
    }
</style>

</head>
<body>

    <header>
        <div class="logo">
            <img src="raw/darkahputih.png" alt="Logo">
        </div>
        <nav>
            <a href="#">BERANDA</a>
            <a href="<?= base_url('kontak'); ?>">KONTAK</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-text">
            <h2>Selamat Datang di</h2>
            <h1>SIMDA<br>AJIB</h1>
            <p>Depot Air Isi Ulang dan Air Kemasan</p>
            <a href="/login">Mulai Kelola</a>
        </div>
        <div class="hero-image">
        <img src="raw/ajib awal.png" alt="" style="width: 95%; max-width: 1000px;">
        </div>
    </section>

</body>
</html>
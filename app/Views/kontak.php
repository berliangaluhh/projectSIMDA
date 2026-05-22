<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: #ffffff !important;
    }

    .blue-wrapper {
        width: calc(100% - 160px);
        height: 100vh;
        margin: 0 auto;
        background: #ADD8E7;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        padding-top: 40px;
        box-sizing: border-box;
    }

    .contact-title {
        font-size: 65px;
        font-family: 'Amelia', cursive;
        color: black;
        width: 88%;
        text-align: left;
        margin-left: 10px;
        margin-bottom: 20px;
    }

    .contact-cards {
        display: flex;
        gap: 50px;
        margin-top: 10px;
        margin-bottom: 40px;
    }

    .contact-card {
        background: #fff;
        width: 515px;
        height: 260px;        /* ⬆️ DIPANJANGIN */
        border-radius: 10px;
        padding: 25px 20px;
        border: 2px solid #d6d6d6;
        text-align: center;
        box-shadow: 0 4px 7px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 10px;
    }

    .contact-img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin: 0 auto;
    }

    .contact-card h3 {
        font-size: 18px;
        font-weight: 700;
    }

    .contact-card p {
        font-size: 14px;
        line-height: 1.5;
        padding: 0 10px;
    }

    .btn-back-login {
        background: #2c3e91;
        color: #fff;
        padding: 12px 36px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        margin-top: 30px;      /* ⬇️ DITURUNIN */
        box-shadow: 2px 3px 6px rgba(0,0,0,0.25);
    }

    .btn-back-login:hover {
        background: #1b2870;
    }
</style>


<div class="blue-wrapper">

    <h1 class="contact-title">Hubungi Kami</h1>

    <div class="contact-cards">
        
        <div class="contact-card">
            <img src="https://cdn-icons-png.flaticon.com/512/1034/1034131.png" class="contact-img">
            <h3>Kontak Pusat</h3>
            <p>
                Admin : Bapak Andi <br>
                WhatsApp : +62 812-3456-7890 <br>
                Email : admin@simdaajib.com
            </p>
        </div>

        <div class="contact-card">
            <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" class="contact-img">
            <h3>Kontak Bantuan</h3>
            <p>
                Admin : Ibu Sarah <br>
                WhatsApp : +62 813-9988-1122 <br>
                Email : support@simdaajib.com
            </p>
        </div>


    </div>

    <a href="<?= base_url('/'); ?>" class="btn-back-login">
        Kembali ke Beranda
    </a>

</div>

<?= $this->endSection() ?>

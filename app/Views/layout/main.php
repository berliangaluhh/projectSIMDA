<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Dashboard'; ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <link rel="stylesheet" href="/css/notifikasi.css">
</head>

<body>


    <header class="header">
        <div class="left">
            <h2>LOGO</h2>
        </div>

        <div class="right">
<!-- \           <button id="notifBtn" class="notif-btn">
                <i class="fa-solid fa-bell"></i>
                <span class="notif-dot"></span>
            </button> -->

            <button class="logout-btn">Keluar</button>
        </div>
    </header>

  
    <!-- <div id="notifPopup" class="notif-popup-overlay">
        <div class="notif-popup">

            <div class="notif-header">
                <span>Notifikasi Baru Diterima</span>
                <button id="closeNotif" class="close-btn">&times;</button>
            </div>

            <div class="notif-list">

                <a href="/detail-pesan/1" class="notif-item">
                    <div class="notif-icon"></div>
                    <div class="notif-text">
                        <strong>Pesan Masuk</strong>
                        <p>Lorem ipsum dolor sit amet, consectetur elit...</p>
                    </div>
                    <span class="notif-time">3 menit lalu</span>
                </a>

                <a href="/detail-pesan/2" class="notif-item">
                    <div class="notif-icon"></div>
                    <div class="notif-text">
                        <strong>Pesan Masuk</strong>
                        <p>Lorem ipsum dolor sit amet, consectetur elit...</p>
                    </div>
                    <span class="notif-time">10 menit lalu</span>
                </a>

            </div>

        </div>
    </div> -->

    <main>
        <?= $this->renderSection('content'); ?>
    </main>

    <script src="/js/notifikasi.js"></script>

</body>

</html>
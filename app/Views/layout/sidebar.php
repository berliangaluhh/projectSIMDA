<?php 
    $uri = service('uri');

    $seg1 = strtolower($uri->getSegment(1) ?? '');
    $seg2 = strtolower($uri->getSegment(2) ?? '');

    // grup halaman pelaporan
    $isPelaporanGroup = in_array($seg1, [
        'pelaporan', 'permintaan', 'permintaanform', 'penerimaan', 'progress', 'kurir'
    ]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Dashboard') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('css/notifikasi.css') ?>">

    <style>
        * { font-family: 'Poppins', sans-serif; }

        body {
            background-color: #add8e7;
            margin: 0;
            padding: 0;
        }

        /* NAVBAR */
        .main-header {
            background-color: white;
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .brand-text {
            display:flex;
            flex-direction:column;
            line-height:1;
            padding-left: 1.5rem;
        }

        .brand-title { 
            font-weight:700; 
            color:#2d4081; 
            font-size:18px; 
        }
        .brand-sub { 
            font-size:12px; 
            color:#2d4081; 
            opacity:0.8; 
        }

        .btn-logout, 
        .btn-notif {
            background-color: #2d4081;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            transition: all 0.3s ease;
        }
        .btn-logout:hover, 
        .btn-notif:hover {
            background-color: white;
            color: #2d4081;
            box-shadow: inset 0 0 0 2px #2d4081;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 70px;
            left: 0;
            width: 200px;
            height: calc(100vh - 70px);
            background-color: white;
            border-right: 1px solid #add8e7;
            box-shadow: 2px 0 5px rgba(0,0,0,0.05);
            overflow-y: auto;
            z-index: 900;
        }

        .sidebar .nav-link {
            border-bottom: 1px solid #add8e7;
            border-top: 1px solid #add8e7;
            color: #333;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover {
            background-color: #e2f6fc;
            color: #000;
        }

        .sidebar .nav-link.active {
            background-color: #add8e7;
            color: #000;
            font-weight: bold;
        }

        li {
            width: 183px;
        }

        .submenu {
            margin-left: 1.5rem;
        }

        .submenu .nav-link {
            border: none;
            border-left: 3px solid #9cc8d8;
        }

        /* CONTENT */
        main {
            margin-top: 80px;
            margin-left: 220px;
            padding: 25px;
            min-height: 100vh;
        }
    </style>
</head>

<body>
    <header class="main-header shadow-sm">
        <div class="d-flex align-items-center">
            <img src="<?= base_url('raw/ajib.png') ?>" alt="Ajib" width="45" class="me-2">
            <img src="<?= base_url('raw/darkah.png') ?>" alt="Darkah" width="45">
            <div class="brand-text">
                <div class="brand-title">SIMDA AJIB</div>
                <div class="brand-sub">Depot Air Isi Ulang dan Air Kemasan</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <!-- <button id="notifBtn" class="btn-notif"><i class="bi bi-bell-fill"></i></button> -->
            <button class="btn-logout" onclick="window.location.href='<?= base_url('landing') ?>'">Keluar</button>
        </div>
    </header>

    <div class="sidebar p-3">
        <ul class="nav flex-column">
            <li class="nav-item"><br></li>

            <!-- PRODUK -->
            <li class="nav-item">
                <a href="/dashboard/produk" 
                class="nav-link <?= strpos(current_url(true), 'produk') !== false ? 'active' : '' ?>">
                Produk
                </a>
            </li>

        <li class="nav-item">
            <a href="/pelaporan" 
                class="nav-link <?= $seg1==='pelaporan' ? 'active' : '' ?>">
                Pelaporan
            </a>

            <div class="collapse submenu <?= $isPelaporanGroup ? 'show' : '' ?>" id="submenuPelaporan">

                <a href="/permintaan" 
                    class="nav-link <?= in_array($seg1, ['permintaan','permintaanform']) ? 'active' : '' ?>">
                    Permintaan
                </a>



                <a href="/progress" 
                    class="nav-link <?= in_array($seg1, ['progress','kurir']) ? 'active' : '' ?>">
                    Progress
                </a>

                <!-- <a href="/penerimaan" 
                    class="nav-link <?= $seg1==='penerimaan' ? 'active' : '' ?>">
                    Penerimaan
                </a> -->

            </div>
        </li>


            <li class="nav-item">
                <a href="/cabang" class="nav-link <?= $seg1==='cabang' ? 'active' : '' ?>">
                    Cabang
                </a>
            </li>
        </ul>
    </div>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- POPUP NOTIFIKASI
    <div id="notifPopup" class="notif-popup-overlay">
        <div class="notif-popup">
            <div class="notif-header">
                <span>Notifikasi Baru Diterima</span>
                <button id="closeNotif" class="close-btn">&times;</button>
            </div>

            <div class="notif-list" id="notifList"></div>
        </div>
    </div> -->


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/notifikasi.js') ?>"></script>
</body>
</html>

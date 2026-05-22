<!-- app/Views/layout/template.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= esc($title ?? 'Dashboard') ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?= base_url('css/notifikasi.css') ?>">

  <style>
    * { font-family: 'Poppins', sans-serif; }
    body {
      background: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url("<?= base_url('raw/bg%201.png') ?>") no-repeat center center / cover;      min-height: 100vh;
      margin: 0;
      padding-top: 80px; /* untuk navbar */
    }

    /* Navbar */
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
        color:var(--blue); 
        font-size:18px; 
    }
    .brand-sub { 
        font-size:12px; 
        color:var(--blue); 
        opacity:0.8; 
    }

    /* Tombol logout & notif */
    .btn-logout, .btn-notif {
      background-color: #2d4081;
      color: white;
      border: none;
      border-radius: 10px;
      padding: 8px 16px;
      transition: all 0.3s ease;
    }

    .btn-notif i {
      font-size: auto;
    }

    .btn-logout:hover, .btn-notif:hover {
      background-color: white;
      color: #2d4081;
      box-shadow: inset 0 0 0 2px #2d4081;
    }

    main {
      text-align: center;
      margin-top: 40px;
      padding-bottom: 70px; /* beri ruang agar konten tak tertutup footer */
    }

    .content {
      margin-top: 100px;
      text-align: center;
      color: #2d4081;
    }
    .content h1 {
      font-weight: 700;
    }

    /* Search bar */
    .search-bar {
      margin: 20px auto 40px;
      max-width: 400px;
      position: relative;
    }

    .search-bar input {
      width: 100%;
      border: 2px solid #2d4081;
      border-radius: 50px;
      padding: 10px 45px 10px 20px;
      outline: none;
    }

    .search-bar button {
      position: absolute;
      right: 10px;
      top: 6px;
      background: #fff;
      border: none;
      color: #2d4081;
      font-size: 18px;
    }

    /* Kotak menu */
    .menu-cards {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
    }

    .menu-card {
      background: linear-gradient(to bottom, #e3f5ff, #cde9ff);
      width: 260px;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
      padding: 25px 15px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .menu-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .menu-card i {
      font-size: 45px;
      color: #2d4081;
      margin-bottom: 15px;
    }

    .menu-card h5 {
      font-weight: 700;
      color: #2d4081;
    }

    .menu-card p {
      font-size: 14px;
      color: #000;
      margin-top: 10px;
    }

    footer {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background-color: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(6px);
      text-align: center;
      font-weight: 700;
      color: #000;
      padding: 10px 0;
      box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.1);
      z-index: 999;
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
      <!-- <button id="notifBtn" class="btn-notif">
          <i class="fa fa-bell"></i>
      </button> -->
      <button class="btn-logout" onclick="window.location.href='<?= base_url('landing') ?>'">
        Keluar
      </button>
    </div>
  </header>

  <main>
    <?= $this->renderSection('content') ?>
  </main>

  <footer>AJIB DARKAH</footer>

<!-- <div id="notifPopup" class="notif-popup-overlay">
    <div class="notif-popup">
        
        <div class="notif-header">
            <span>Notifikasi Baru Diterima</span>
            <button id="closeNotif" class="close-btn">&times;</button>
        </div>

        <div class="notif-list" id="notifList">
        </div>

    </div>
</div> -->

<script src="<?= base_url('js/notifikasi.js') ?>"></script>

</body>
</html>

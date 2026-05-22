<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<main>
  <div class="content" style="margin-top:20px;">
    <h1>Selamat Datang, Manager Cabang</h1><br><br><br><br>
  </div>

  <div class="menu-cards">
    <!-- Menu Produk -->
    <a href="<?= base_url('dashboard/produk') ?>" class="menu-card text-decoration-none">
      <i class="fa fa-cube"></i>
      <h5>Produk</h5>
      <p>Laman ini berisi jenis, ukuran, dan harga produk</p>
    </a>

    <!-- Menu Pelaporan -->
    <a href="<?= base_url('pelaporan') ?>" class="menu-card text-decoration-none">
      <i class="fa fa-clipboard"></i>
      <h5>Pelaporan</h5>
      <p>Laman ini berisi data produk yang ada di pusat dan cabang</p>
    </a>

    <!-- Menu Cabang -->
    <a href="<?= base_url('cabang') ?>" class="menu-card text-decoration-none">
      <i class="fa fa-building"></i>
      <h5>Cabang</h5>
      <p>Laman ini berisi tentang informasi semua cabang</p>
    </a>
  </div>

  <footer>AJIB DARKAH</footer>
</main>
<?= $this->endSection() ?>

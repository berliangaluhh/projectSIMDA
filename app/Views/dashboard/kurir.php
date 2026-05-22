<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<main>
  <div class="content" style="margin-top:20px;">
    <h1>Selamat Datang, Kurir </h1><br><br><br><br>
  </div>

  <div class="menu-cards">
    <a href="<?= base_url('progress') ?>" class="menu-card text-decoration-none">
      <i class="fa fa-clipboard"></i>
      <h5>Progress</h5>
      <p>Laman ini berisi data pengiriman yang diajukan.</p>
    </a>
  </div>

  <footer>AJIB DARKAH</footer>
</main>
<?= $this->endSection() ?>
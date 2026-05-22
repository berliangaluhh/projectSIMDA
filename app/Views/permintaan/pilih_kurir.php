<?= $this->extend('layout/sidebar') ?>
<?= $this->section('content') ?>

<style>
    body{
        background: #bfe0ec !important;
    }

    .container-wrap {
        border-radius: 15px !important;
        padding: 25px;
        background: #ffffff;
    }

    /* Judul besar */
    .title-page {
        font-size: 60px;
        font-weight: 800;
        text-align: center;
        margin-bottom: 35px;
        letter-spacing: 1px;
        font-family: 'Luckiest Guy', cursive;
        color: #000;
    }


    /* Label */
    .label-text {
        font-size: 20px;
        font-weight: 700;
        color: #111;
        margin-bottom: 10px;
        display: block;
    }

    /* Input Dropdown mirip desain */
    select.courier-select {
        width: 100%;
        height: 48px;
        border-radius: 10px;
        border: 1.8px solid #777;
        padding: 0 15px;
        font-size: 17px;
        outline: none;
    }

    select.courier-select:focus {
        border: 2px solid #0d2a80;
    }

    /* Tombol simpan */
    .btn-save {
        margin-top: 40px;
        float: right;
        padding: 14px 28px;
        font-size: 18px;
        font-weight: 600;
        background: #233d91;
        color: white;
        border-radius: 18px;
        border: none;
        cursor: pointer;
    }

    .btn-save:hover{
        background: #1b2f73;
        transition: .25s;
    }
</style>

<link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">

<h1 class="mb-4" style="font-size: 50px; font-family: 'Amelia', cursive; margin-bottom: 25px;">Penugasan Kurir</h1>
<div class="container-wrap">

    <div class="assign-box">

        <form action="<?= base_url('/permintaan/simpanKurir'); ?>" method="post">
            <input type="hidden" name="id_permintaan" value="<?= esc($permintaan['id_permintaan']) ?>">

            <label class="label-text">Pilih Kurir</label>
            <select name="id_kurir" class="courier-select" required>
                <option value="">— Pilih Kurir —</option>
                <?php foreach ($kurir as $k): ?>
                    <option value="<?= esc($k['id_kurir']) ?>">
                        <?= esc($k['nama_kurir']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn-save">Simpan Penugasan</button>

        </form>
    </div>
</div>

<?= $this->endSection() ?>

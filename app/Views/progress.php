<?= $this->extend($layout) ?>
<?= $this->section('content') ?>

<style>
    body {
        font-family: 'Poppins', sans-serif;
    }

    .container-progress {}

    h1 {
        font-size: 50px;
        font-family: 'Amelia', cursive;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        background: white;
        border-collapse: collapse;
        border: 1px solid #dcdcdc;
        border-radius: 12px !important;
        overflow: hidden;
        padding: 25px;
    }

    table th {
        padding: 14px;
        text-align: left;
        background: #ffffff;
        border-right: 1px solid #e5e5e5;
        font-weight: 600;
        font-size: 14px;
    }

    table td {
        padding: 12px;
        border-right: 1px solid #e5e5e5;
        border-bottom: 1px solid #efefef;
        font-size: 14px;
    }

    table tr:hover td {
        background: #f8fbff;
    }

    table tr:first-child {
        border-bottom: 2px solid #c9d2e3;
    }

    .btn-edit {
        padding: 8px 16px;
        border: none;
        background: #1a3d7c;
        color: white;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-kurir {
        margin-top: 30px;
        padding: 12px 25px;
        background: #314f9f;
        color: white;
        border-radius: 10px;
        border: none;
    }

    .alert-success {
        background: #daf5dc;
        border: 1px solid #4CAF50;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 20px;
        color: #2e6140;
        font-weight: 600;
    }
</style>

<div class="container-progress">
    <h1>Progress</h1>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>Nama Cabang</th>
            <th>ID Permintaan</th>
            <th>Nama Kurir</th>
            <th>Kendaraan</th>
            <th>Status Pengiriman</th>
            <th>Bukti Pengiriman</th>
            <th>Aksi</th>
        </tr>

        <?php if (!empty($progress)) : ?>
            <?php foreach ($progress as $row) : ?>
                <tr>
                    <td><?= $row['nama_cabang']; ?></td>
                    <td><?= $row['id_permintaan']; ?></td>
                    <td><?= $row['nama_kurir']; ?></td>
                    <td><?= $row['kendaraan']; ?></td>
                    <td><?= $row['status_pengiriman'] ?: 'Menunggu Pickup' ?></td>
                    <td>
                        <?php if ($row['bukti_pengiriman']) : ?>
                            <a href="<?= base_url('uploads/bukti/'.$row['bukti_pengiriman']) ?>" target="_blank">
                                Lihat Bukti
                            </a>
                        <?php else : ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/progress/edit/<?= $row['id']; ?>">
                            <button class="btn-edit">Edit</button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align:center;">Belum ada data.</td>
            </tr>
        <?php endif; ?>
    </table>

    <a href="/kurir">
        <button class="btn-kurir" style="background-color:#2c3e91; color:white; border-radius:8px;">Lihat Data Kurir</button>
    </a>
</div>

<?= $this->endSection() ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Permintaan</title>

    <style>
        body {
            background: #ffffffff;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            width: 85%;
            margin: 30px auto;
            background: #b8e1f4;
            padding: 40px;
            border-radius: 15px;
        }

        h1 {
            font-size: 45px;
            font-family: 'Amelia', cursive;
        }

        h3 {
            margin-top: 10px;
            font-size: 20px;
            font-weight: bold;
        }

        .table-box {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #444;
            padding: 12px;
            text-align: center;
        }

        /* BUTTON AREA */
        .btn-wrapper {
            margin-top: 30px;
        }

        .btn {
            padding: 10px 30px;
            border: none;
            border-radius: 8px;
            background: #314f9f;
            color: white;
            margin-right: 10px;
            cursor: pointer;
        }

        .btn-tolak {
            background: #b93636;
        }

        .btn-home {
            background: #314f9f;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Detail Permintaan</h1>

    <h3><?= $cabang ?></h3>

    <div class="table-box">
        <table>
            <tr>
                <th>Produk</th>
                <th>Ukuran</th>
                <th>Stok</th>
            </tr>

            <?php foreach ($produk as $row) : ?>
            <tr>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['ukuran'] ?></td>
                <td><?= $row['stok'] ?></td>
            </tr>
            <?php endforeach; ?>

        </table>
    </div>

    <div class="btn-wrapper">
        <button class="btn">Terima</button>
        <button class="btn btn-tolak">Tolak</button><br><br>
        <a href="/permintaan_view">
            <button class="btn btn-home" style="padding: 10px 20px;">
                Kembali Ke Halaman Utama
            </button>
        </a>

    </div>
</div>

</body>
</html>
<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table      = 'produk';
    protected $primaryKey = 'id_produk';

    protected $allowedFields = [
        'id_user',        // FK dari tabel user
        'nama_produk',
        'uk_produk',
        'harga',
        'stok',
        'gambar',
    ];
}

?>
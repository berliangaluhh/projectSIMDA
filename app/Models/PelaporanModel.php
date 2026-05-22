<?php

namespace App\Models;

use CodeIgniter\Model;

class PelaporanModel extends Model
{
    protected $table = 'pelaporan';
    protected $primaryKey = 'id_pelaporan';

    protected $allowedFields = [
        'id_cabang',
        'id_produk',
        'stok',
        'masuk',
        'keluar'
    ];
}

?>
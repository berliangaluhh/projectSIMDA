<?php

namespace App\Models;

use CodeIgniter\Model;

class PenerimaanModel extends Model
{
    protected $table = 'penerimaan';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_kurir',
        'id_kurir',
        'alamat_kurir',
        'kendaraan'
    ];
}

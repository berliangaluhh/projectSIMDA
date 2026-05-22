<?php

namespace App\Models;

use CodeIgniter\Model;

class ValidasiModel extends Model
{
    protected $table = 'validasi_permintaan';
    protected $primaryKey = 'id_validasi';

    protected $allowedFields = [
        'id_permintaan',
        'status',
        'catatan',
        'tanggal_validasi'
    ];

    protected $useTimestamps = false;
}
?>
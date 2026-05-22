<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgressModel extends Model
{
    protected $table = 'progress_pengiriman';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'id_permintaan',
        'id_kurir',
        'nama_kurir',
        'kendaraan',
        'status_pengiriman',
        'bukti_pengiriman'
    ];
}

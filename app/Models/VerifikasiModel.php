<?php

namespace App\Models;

use CodeIgniter\Model;

class VerifikasiModel extends Model
{
    protected $table = 'progress_kurir';
    protected $primaryKey = 'id_progress';

    protected $allowedFields = [
        'nama_cabang',
        'id_permintaan',
        'nama_kurir',
        'kendaraan',
        'status_pengiriman',
        'bukti'
    ];
}

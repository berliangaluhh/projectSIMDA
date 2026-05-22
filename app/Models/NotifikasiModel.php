<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table            = 'notifikasi';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_permintaan',
        'judul',
        'pesan',
        'role_penerima',  // <— TAMBAHAN PENTING
        'status',
        'created_at'
    ];

    protected $useTimestamps = true;
}

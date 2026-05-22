<?php

namespace App\Models;

use CodeIgniter\Model;

class PermintaanModel extends Model
{
    protected $table = 'permintaan';
    protected $primaryKey = 'id_permintaan';

    protected $allowedFields = [
        'cabang',
        'produk',
        'jumlah',
        'catatan',
        'tanggal',
        'bukti',
        'status'
    ];

    public function getNewRequests()
    {
        return $this->where('status', 'pending')
                    ->orderBy('tanggal', 'DESC')
                    ->findAll();
    }
}
?>

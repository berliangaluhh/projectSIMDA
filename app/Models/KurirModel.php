<?php

namespace App\Models;

use CodeIgniter\Model;

class KurirModel extends Model
{
    protected $table            = 'kurir';
    protected $primaryKey       = 'id_kurir';
    protected $useAutoIncrement = false; // KARENA ID DIINPUT MANUAL

    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_kurir',
        'nama_kurir',
        'alamat',
        'kendaraan',
        'penempatan',
        'foto'
    ];
}
?>
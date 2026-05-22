<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class DetailPermintaan extends BaseController
{
    public function index()
    {
        // Sementara datanya static dulu.
        // Nanti bisa diganti berdasarkan ID permintaan yang diterima dari notifikasi.
        $data = [
            'cabang' => 'Cabang Purwokerto',
            'produk' => [
                ['nama' => 'Air Mineral', 'ukuran' => '330ml', 'stok' => 25],
                ['nama' => 'Gelas Plastik', 'ukuran' => '12oz', 'stok' => 60],
                ['nama' => 'Tisu', 'ukuran' => 'Besar', 'stok' => 40],
            ]
        ];

        return view('detail_permintaan', $data);
    }
}
<?php

namespace App\Controllers;

use App\Models\PelaporanModel;
use App\Models\ProdukModel;

class Pelaporan extends BaseController
{
    public function index()
    {
        $ProdukModel = new ProdukModel();
        $PelaporanModel = new PelaporanModel();
        
        $data['title'] = 'Pelaporan Cabang';

        $data['pelaporan'] = $PelaporanModel
            ->select('pelaporan.*, produk.nama_produk')
            ->join('produk', 'produk.id_produk = pelaporan.id_produk')
            ->findAll();
         
        return view('pelaporan_view', $data);
    }

    public function edit($id)
    {
        $PelaporanModel = new PelaporanModel();

        $get = $PelaporanModel
            ->select('pelaporan.*, produk.nama_produk')
            ->join('produk', 'produk.id_produk = pelaporan.id_produk')
            ->where('pelaporan.id_pelaporan', $id)
            ->first();

        if(!$get){
            return redirect()->to('/pelaporan');
        }

        return view('pelaporan_edit', [
            'data' => $get,
            'id' => $id
        ]);
    }

    public function update($id)
    {
        $PelaporanModel = new PelaporanModel();

        $PelaporanModel->update($id, [
            'stok'   => $this->request->getPost('stok'),
            'masuk'  => $this->request->getPost('masuk'),
            'keluar' => $this->request->getPost('keluar'),
        ]);

        session()->setFlashdata('success', 'Data stok berhasil diupdate!');
        return redirect()->to('/pelaporan');
    }
}
?>
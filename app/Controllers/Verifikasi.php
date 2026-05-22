<?php

namespace App\Controllers;

use App\Models\VerifikasiModel;

class Verifikasi extends BaseController
{
    public function index()
    {
        return view('verifikasi/index');
    }

    public function simpan()
    {
        $model = new VerifikasiModel();

        $data = [
            'nama_cabang'        => $this->request->getPost('nama_cabang'),
            'id_permintaan'      => $this->request->getPost('id_permintaan'),
            'nama_kurir'         => $this->request->getPost('nama_kurir'),
            'kendaraan'          => $this->request->getPost('kendaraan'),
            'status_pengiriman'  => $this->request->getPost('status_pengiriman'),
        ];

        // Upload bukti
        $file = $this->request->getFile('bukti');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/bukti/', $newName);
            $data['bukti'] = $newName;
        }

        $model->insert($data);

        return redirect()->to('/verifikasi')->with('success', 'Progress berhasil ditambahkan!');
    }
}

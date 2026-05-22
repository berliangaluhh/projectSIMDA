<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenerimaanModel;

class Penerimaan extends BaseController
{
    public function index()
    {
        return view('penerima/index', [
            'title' => 'Penerimaan',
            'activePage' => 'penerimaan'
        ]);
    }


    public function simpan()
    {
        $model = new PenerimaanModel();

        $data = [
            'nama_kurir'   => $this->request->getPost('nama_kurir'),
            'id_kurir'     => $this->request->getPost('id_kurir'),
            'alamat_kurir' => $this->request->getPost('alamat_kurir'),
            'kendaraan'    => $this->request->getPost('kendaraan')
        ];

        $model->insert($data);

        return redirect()->to('/penerimaan')->with('success', 'Data berhasil dikirim!');
    }
}

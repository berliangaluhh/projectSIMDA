<?php

namespace App\Controllers;

use App\Models\PermintaanModel;
use CodeIgniter\Controller;

class PermintaanForm extends Controller
{
    public function index()
    {
        return view('permintaan/form_permintaan', [
            'title' => 'Permintaan',
            'activePage' => 'permintaan'
        ]);
    }

    public function simpan()
    {
        $model = new PermintaanModel();

        // Ambil data dari form
        $data = [
            'cabang'  => $this->request->getPost('cabang'),
            'produk'  => $this->request->getPost('produk'),
            'jumlah'  => $this->request->getPost('jumlah'),
            'catatan' => $this->request->getPost('catatan'),
            'tanggal' => $this->request->getPost('tanggal'),
        ];

        // Upload bukti (opsional)
        $bukti = $this->request->getFile('bukti');
        if ($bukti && $bukti->isValid() && !$bukti->hasMoved()) {
            $newName = $bukti->getRandomName();
            $bukti->move('uploads/bukti/', $newName);
            $data['bukti'] = $newName;
        }

        // Simpan ke database
        $model->insert($data);

        return redirect()->to(base_url('permintaanform'))->with('success', 'Permintaan berhasil dikirim!');
    }
}

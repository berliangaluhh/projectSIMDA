<?php

namespace App\Controllers;

use App\Models\ProgressModel;
use App\Models\PermintaanModel;
use App\Models\KurirModel;

class Progress extends BaseController
{
    public function index()
    {
        $progressModel = new ProgressModel();
        $role = session()->get('role');

        $data['progress'] = $progressModel
            ->select('progress_pengiriman.*, permintaan.cabang AS nama_cabang')
            ->join('permintaan', 'permintaan.id_permintaan = progress_pengiriman.id_permintaan')
            ->findAll();

        // Tentukan layout
        if ($role === 'kurir') {
            $data['layout'] = 'layout/navbar';     // navbar saja
        } else {
            $data['layout'] = 'layout/sidebar';    // navbar + sidebar
        }

        return view('progress', $data);
    }

    public function edit($id)
    {
        $progressModel = new ProgressModel();
        $permintaanModel = new PermintaanModel();
        $kurirModel      = new KurirModel();

        $progress   = $progressModel->find($id);
        $permintaan = $permintaanModel->find($progress['id_permintaan']);
        $kurir      = $kurirModel->findAll();

        $data = [
            'progress'   => $progress,
            'permintaan' => $permintaan,
            'kurir'      => $kurir
        ];

        return view('edit_progress', $data);
    }

    public function update()
    {
        $progressModel = new ProgressModel();
        $kurirModel    = new KurirModel();

        $id       = $this->request->getPost('id');
        $id_kurir = $this->request->getPost('id_kurir');

        // ⬇ Ambil data kurir berdasarkan pilihan user
        $kurir = $kurirModel->find($id_kurir);

        // Jika belum ada status dikirim dari form → tetap default
        $status = $this->request->getPost('status_pengiriman');
        if(!$status || $status == ""){
            $status = "Menunggu Pickup";
        }

        $data = [
            'nama_kurir'        => $kurir['nama_kurir'],
            'kendaraan'         => $kurir['kendaraan'],
            'status_pengiriman' => $status,
        ];

        // ⬇ Upload bukti hanya jika status Terkirim
        if ($status == "Terkirim") {

            $file = $this->request->getFile('bukti_pengiriman');

            if ($file && $file->isValid() && !$file->hasMoved()) {

                $newName = $file->getRandomName();
                $file->move('uploads/bukti/', $newName);

                $data['bukti_pengiriman'] = $newName;
            }
        }

        $progressModel->update($id, $data);

        return redirect()->to('/progress')->with('success', 'Progress berhasil diupdate!');
    }
}
?>
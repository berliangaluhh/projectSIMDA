<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;

class Notifikasi extends BaseController
{
    public function getNotif()
    {
        $notif = new NotifikasiModel();

        $role = session()->get('role'); // role login

        $data = $notif->where('role_penerima', $role)
                      ->where('status', 0)
                      ->orderBy('created_at', 'DESC')
                      ->findAll();

        return $this->response->setJSON($data);
    }


    public function read($id)
    {
        $notif = new NotifikasiModel();

        $notif->update($id, ['status' => 1]);

        return $this->response->setJSON(['success' => true]);
    }


    // Untuk membuat notifikasi
    public function create($rolePenerima, $judul, $pesan, $idPermintaan = null)
    {
        $notif = new NotifikasiModel();

        $notif->insert([
            'role_penerima' => $rolePenerima,
            'judul'         => $judul,
            'pesan'         => $pesan,
            'id_permintaan' => $idPermintaan,
            'status'        => 0
        ]);
    }
}

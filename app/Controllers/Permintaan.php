<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PermintaanModel;
use App\Models\ProgressModel;
use App\Models\KurirModel;
use App\Models\NotifikasiModel; // ← WAJIB TAMBAH INI

class Permintaan extends BaseController
{
    public function index()
    {
        $model = new PermintaanModel();

        $data = [
            'title'      => 'Permintaan',
            'permintaan' => $model->findAll(),
            'activePage' => 'permintaan'
        ];

        return view('permintaan_view', $data);
    }

    public function simpan()
    {
        $model = new PermintaanModel();

        $data = [
            'cabang'  => $this->request->getPost('cabang'),
            'produk'  => $this->request->getPost('produk'),
            'jumlah'  => $this->request->getPost('jumlah'),
            'catatan' => $this->request->getPost('catatan'),
            'tanggal' => $this->request->getPost('tanggal'),
            'status'  => 'menunggu'
        ];

        $model->insert($data);

        // Ambil ID permintaan terbaru
        $idPermintaan = $model->insertID();

        // Simpan notifikasi permintaan baru (untuk kepala_karyawan_pusat)
        $notifModel = new NotifikasiModel();
        $notifModel->save([
            'id_permintaan' => $idPermintaan,
            'judul'         => 'Permintaan Baru',
            'pesan'         => 'Permintaan baru dari ' . $this->request->getPost('cabang'),
            'status'        => 0,
            'created_at'    => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/permintaan')->with('success', 'Permintaan berhasil dikirim!');
    }

    public function validasi($id)
    {
        $permintaanModel = new PermintaanModel();
        $kurirModel      = new KurirModel();
        $progressModel   = new ProgressModel();

        $data['permintaan'] = $permintaanModel->find($id);
        $data['kurir']      = $kurirModel->findAll();

        $assigned = $progressModel->where('id_permintaan', $id)->first();
        $data['assigned'] = $assigned ?: null;

        return view('permintaan/validasi_form', $data);
    }

    public function simpanValidasi()
    {
        $permintaanModel = new PermintaanModel();

        $id      = $this->request->getPost('id_permintaan');
        $status  = $this->request->getPost('status');
        $catatan = $this->request->getPost('catatan');

        // Update status permintaan
        $permintaanModel->update($id, [
            'status'  => $status,
            'catatan' => $catatan
        ]);

        // Jika DISETUJUI → ke halaman pilih kurir
        if ($status === "disetujui") {
            return redirect()->to('/permintaan/pilihKurir/' . $id)
                             ->with('success', 'Permintaan disetujui — silakan tugaskan kurir.');
        }

        // Jika DITOLAK
        return redirect()->to('/permintaan')->with('error', 'Permintaan ditolak.');
    }

    public function pilihKurir($id)
    {
        $permintaanModel = new PermintaanModel();
        $kurirModel      = new KurirModel();

        $data['permintaan'] = $permintaanModel->find($id);
        $data['kurir']      = $kurirModel->findAll();

        return view('permintaan/pilih_kurir', $data);
    }

    public function simpanKurir()
    {
        $progressModel = new ProgressModel();

        $id_permintaan = $this->request->getPost('id_permintaan');
        $id_kurir      = $this->request->getPost('id_kurir');

        $permintaanModel = new PermintaanModel();
        $permintaan      = $permintaanModel->find($id_permintaan);

        $kurirModel = new KurirModel();
        $kurir      = $kurirModel->find($id_kurir);

        // Simpan progress pengiriman
        $progressModel->insert([
            'id_permintaan'     => $id_permintaan,
            'nama_cabang'       => $permintaan['cabang'],
            'nama_kurir'        => $kurir['nama_kurir'],
            'kendaraan'         => $kurir['kendaraan'],
            'status_pengiriman' => 'belum dikirim'
        ]);

        return redirect()->to('/progress')->with('success', 'Kurir berhasil ditugaskan!');
    }
}

<?php

namespace App\Controllers;

use App\Models\KurirModel;

class Kurir extends BaseController
{
    protected $kurirModel;

    public function __construct()
    {
        $this->kurirModel = new KurirModel();
    }

    public function index()
    {
        $data['kurir'] = $this->kurirModel
            ->orderBy('nama_kurir', 'ASC')
            ->findAll();

        // FILE VIEW YANG DIPAKAI HARUS: views/kurir/index.php
        return view('kurir/index', $data);
    }

    public function tambah()
    {
        return view('kurir/tambah');
    }

    public function simpan()
    {
        // Ambil file
        $fileFoto = $this->request->getFile('foto');

        // Cek apakah file valid & berhasil diupload
        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {

            // Generate nama random agar tidak bentrok
            $namaFoto = $fileFoto->getRandomName();

            // Pindahkan file ke folder public/uploads
            $fileFoto->move('uploads', $namaFoto);

        } else {
            // Jika kolom foto NOT NULL → harus isi foto
            $namaFoto = null; 
        }

        // Simpan ke database
        $this->kurirModel->save([
            'id_kurir'   => $this->request->getPost('id_kurir'),
            'nama_kurir' => $this->request->getPost('nama_kurir'),
            'alamat'     => $this->request->getPost('alamat'),
            'kendaraan'  => $this->request->getPost('kendaraan'),
            'penempatan' => $this->request->getPost('penempatan'),
            'foto'       => $namaFoto
        ]);

        session()->setFlashdata('success', 'Data kurir berhasil ditambahkan!');
        return redirect()->to('/kurir');
    }
}
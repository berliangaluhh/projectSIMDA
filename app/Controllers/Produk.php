<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Produk extends BaseController
{
    public function index()
    {
        $produkModel = new ProdukModel();
        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            $produkModel
                ->groupStart()
                ->like('nama_produk', $keyword)
                ->orLike('uk_produk', $keyword)
                ->orLike('harga', $keyword)
                ->groupEnd();
        }

        $data = [
            'produk' => $produkModel->orderBy('id_produk', 'DESC')->findAll(),
            'keyword' => $keyword
        ];

        return view('produk_view', $data);
    }

    public function tambah()
    {
        return view('produk_form');
    }

    public function simpan()
    {
        $produkModel = new ProdukModel();

        // Validasi form sederhana
        $validation = $this->validate([
            'nama_produk' => 'required',
            'uk_produk' => 'required',
            'harga' => 'required|numeric',
            'gambar' => 'uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Upload gambar
        $file = $this->request->getFile('gambar');
        $namaFile = $file->getRandomName();
        $file->move('raw', $namaFile);

        // Insert DB
        $produkModel->insert([
            'nama_produk'    => $this->request->getPost('nama_produk'),
            'uk_produk'  => $this->request->getPost('uk_produk'),
            'harga'          => $this->request->getPost('harga'),
            'gambar'         => $namaFile,
        ]);

        session()->setFlashdata('success', 'Produk berhasil ditambahkan!');
        return redirect()->to('/produk');
    }
}
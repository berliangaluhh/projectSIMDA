<?php

namespace App\Controllers;

use App\Models\CabangModel;

class Cabang extends BaseController
{
    public function index()
    {
        $model = new CabangModel();

        // Ambil data pencarian (jika ada)
        $keyword = $this->request->getGet('keyword');
        if ($keyword) {
            $data['cabang'] = $model->like('nama_cabang', $keyword)->findAll();
        } else {
            $data['cabang'] = $model->findAll();
        }

        $data['title'] = 'Cabang';
        return view('cabang/index', $data);
    }

    public function detail($id)
    {
        $model = new CabangModel();
        $data['cabang'] = $model->find($id);

        if (!$data['cabang']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cabang tidak ditemukan.');
        }

        return view('cabang/detail', $data);
    }
}

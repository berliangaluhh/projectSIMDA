<?php

namespace App\Controllers;
use App\Models\ProdukModel; // tambahkan ini untuk memanggil model

class Dashboard extends BaseController
{
    public function index()
    {
        $session = session();

        // Jika belum login, arahkan ke halaman login
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Ambil role dari session
        $role = $session->get('role');

        // Arahkan sesuai role
        switch ($role) {
            case 'manager_pusat':
                return redirect()->to('/dashboard/manager_pusat');
            case 'manager_cabang':
                return redirect()->to('/dashboard/manager_cabang');
            case 'kepala_karyawan_pusat':
                return redirect()->to('/dashboard/kepala_karyawan_pusat');
            case 'kepala_karyawan_cabang':
                return redirect()->to('/dashboard/kepala_karyawan_cabang');
            case 'kurir':
                return redirect()->to('/dashboard/kurir');
            default:
                return view('dashboard/dashboard'); // fallback jika role tak dikenal
        }
    }

    public function manager_pusat()
    {
        return view('dashboard/manager_pusat');
    }

    public function manager_cabang()
    {
        return view('dashboard/manager_cabang');
    }

    public function kepala_karyawan_pusat()
    {
        return view('dashboard/kepala_karyawan_pusat');
    }

    public function kepala_karyawan_cabang()
    {
        return view('dashboard/kepala_karyawan_cabang');
    }

    public function kurir()
    {
        return view('dashboard/kurir');
    }

    public function produk()
    {
        $produkModel = new ProdukModel();

        // ambil semua data produk
        $data['produk'] = $produkModel->findAll();

        // kirim data ke view
        return view('/produk_view', $data);
    }

    public function pelaporan()
    {
      return view('/pelaporan_view');

    }

    public function cabang()
    {
        return view('/cabang_view');
    }
}

<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function loginPost()
    {
        $session = session();
        $model = new UserModel();

        $nama_cabang = $this->request->getPost('nama_cabang');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan nama cabang
        $user = $model->where('nama_cabang', $nama_cabang)->first();

        if ($user) {
            // Login tanpa hash (karena password belum dienkripsi)
            if ($password === $user['password']) {
                $session->set([
                    'id_user'     => $user['id_user'],
                    'nama_cabang' => $user['nama_cabang'],
                    'role'        => $user['role'],
                    'logged_in'   => true
                ]);

                // Arahkan sesuai role (huruf kecil semua)
                switch ($user['role']) {
                    case 'manager_pusat':
                        return redirect()->to('/dashboard/manager_pusat');
                    case 'kepala_karyawan_pusat':
                        return redirect()->to('/dashboard/kepala_karyawan_pusat');
                    case 'manager_cabang':
                        return redirect()->to('/dashboard/manager_cabang');
                    case 'kepala_karyawan_cabang':
                        return redirect()->to('/dashboard/kepala_karyawan_cabang');
                    case 'kurir':
                        return redirect()->to('/dashboard/kurir');
                    default:
                        $session->setFlashdata('error', 'Role tidak dikenali!');
                        return redirect()->to('/login');
                }

            } else {
                $session->setFlashdata('error', 'Kata sandi salah!');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('error', 'Nama cabang tidak ditemukan!');
            return redirect()->to('/login');
        }
    }

    public function register()
    {
        return view('auth/register');
    }

    public function registerPost()
    {
        $model = new UserModel();

        $email = $this->request->getPost('email');

        // 1. Cek apakah email sudah ada
        $existing = $model->where('email', $email)->first();
        if ($existing) {
            // Kirim warning tanpa error database
            session()->setFlashdata('error', 'Email sudah digunakan! Silakan gunakan email lain.');
            return redirect()->to('/register')->withInput();
        }
       
        $data = [
            'nama_cabang' => $this->request->getPost('nama_cabang'),
            'email'       => $email,
            'password'    => $this->request->getPost('password'), // tetap plain text
            'role'        => $this->request->getPost('role')
        ];

        $model->insert($data);

        session()->setFlashdata('success', 'Akun berhasil dibuat! Silakan login.');
        return redirect()->to('/login');
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function lupa_sandi()
    {
        return view('auth/lupa_sandi');
    }
}

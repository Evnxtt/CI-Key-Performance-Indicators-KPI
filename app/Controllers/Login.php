<?php

namespace App\Controllers;

use App\Models\ModelLogin;

class Login extends BaseController
{
    protected $ModelLogin;
    public function __construct()
    {
        $this->ModelLogin = new ModelLogin();
    }
    public function index()
    {
        $data = [
            'title' => 'Login - IKU',
        ];
        return view('index', $data);
    }
    public function Login()
    {
        if ($this->validate([
            'username' => [
                'label' => 'username',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Wajib Di Isi'
                ]
            ],
            'password' => [
                'label' => 'password',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Wajib Di Isi'
                ]
            ],
        ])) {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');
            $check = $this->ModelLogin->login($username, $password);
            if ($check) {
                session()->set('log', true);
                session()->set('id', $check['id']);
                session()->set('username', $check['username']);
                session()->set('password', $check['password']);
                session()->set('level', $check['level']);
                session()->set('pengguna', $check['pengguna']);
                session()->set('tahun', $check['tahun']);
                session()->setFlashdata('Message', 'Login Berhasil');
                return redirect()->to('/RedirectTA');
            } else {
                session()->setFlashdata('Message', 'Login Gagal');
                return redirect()->to('/RedirectLogin');
            }
        } else {
            session()->setFlashdata('Message', 'Username Dan Password Wajib Di Isi');
            return redirect()->to('/RedirectLogin');
        }
    }
    public function RedirectLogin()
    {
        $data = [
            'title' => 'Admin - IKU',
        ];
        return view('redirectlogin', $data);
    }
    public function RedirectLoginAdmin()
    {
        $data = [
            'title' => 'Admin - IKU',
        ];
        return view('redirectloginadmin', $data);
    }
    public function RedirectLoginUser()
    {
        $data = [
            'title' => 'User - IKU',
        ];
        return view('redirectloginuser', $data);
    }
    public function Logout()
    {
        session()->remove('log');
        session()->remove('id');
        session()->remove('username');
        session()->remove('ikk');
        session()->remove('sasaran_kegiatan');
        session()->remove('nama_iku');
        session()->remove('level');
        session()->remove('tahun');
        session()->setFlashdata('Message', 'Anda Telah Logout');
        return redirect()->to('/RedirectLogin');
    }
    public function AdminLogin()
    {
        $data = [
            'title' => 'Login - IKU',
        ];
        return view('adminindex', $data);
    }
}

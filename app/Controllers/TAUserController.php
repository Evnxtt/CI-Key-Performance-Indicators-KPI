<?php

namespace App\Controllers;

use App\Models\ModelLogin;
use App\Models\DataTahunAnggaranModel;

class TAUserController extends BaseController
{
    protected $ModelLogin;
    protected $datatahunanggaran;
    public function __construct()
    {
        $this->ModelLogin = new ModelLogin();
        $this->datatahunanggaran = new DataTahunAnggaranModel();
    }
    public function TahunAnggaranUser()
    {
        if ($this->validate([
            'tahun_anggaran' => [
                'label' => 'tahun_anggaran',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Wajib Di Isi'
                ]
            ],
            'tahun' => [
                'label' => 'tahun',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Wajib Di Isi'
                ]
            ],
        ])) {
            $tahun_anggaran = $this->request->getPost('tahun_anggaran');
            $tahun = $this->request->getPost('tahun');
            $check = $this->datatahunanggaran->login($tahun_anggaran, $tahun);
            if ($check) {
                session()->set('log', true);
                session()->set('tahun_anggaran', $check['tahun_anggaran']);
                session()->set('tahun', $check['tahun']);
                session()->setFlashdata('Message', 'Login Berhasil');
                return redirect()->to('/RedirectLoginUser');
            } else {
                session()->setFlashdata('Message', 'Login Gagal');
                return redirect()->to('/RedirectLogin');
            }
        } else {
            session()->setFlashdata('Message', 'T.A Wajib Di Isi');
            return redirect()->to('/RedirectLogin');
        }
    }
}

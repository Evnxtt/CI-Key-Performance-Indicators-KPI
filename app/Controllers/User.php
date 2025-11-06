<?php

namespace App\Controllers;

use App\Models\DataIKUModel;
use App\Models\DataUserModel;
use App\Models\DataSasaranModel;
use App\Models\DataIKKModel;
use App\Models\DataManageIKUModel;
use App\Models\DataCapaianTw1Model;
use App\Models\DataCapaianTw2Model;
use App\Models\DataCapaianTw3Model;
use App\Models\DataCapaianTw4Model;
use App\Models\DataQueryIKUModel;
use App\Models\DataFormCapaianIKUModel;
use App\Models\DataCapaianIKUModel;
use App\Models\DataQueryManageIKUModel;
use App\Models\DataTahunAnggaranModel;
use App\Models\ModelLogin;
use App\Models\ModelTw1;

class User extends BaseController
{
    protected $dataikumodel;
    protected $datausermodel;
    protected $datasasaranmodel;
    protected $dataikkmodel;
    protected $datamanageikumodel;
    protected $datacapaiantw1;
    protected $datacapaiantw2;
    protected $datacapaiantw3;
    protected $datacapaiantw4;
    protected $dataqueryiku;
    protected $dataformcapaianiku;
    protected $datacapaianiku;
    protected $dataquerymanageiku;
    protected $datatahunanggaran;
    protected $ModelLogin;
    protected $ModelTw1;
    public function __construct()
    {
        $this->dataikumodel = new DataIKUModel();
        $this->datausermodel = new DataUserModel();
        $this->datasasaranmodel = new DataSasaranModel();
        $this->dataikkmodel = new DataIKKModel();
        $this->datamanageikumodel = new DataManageIKUModel();
        $this->datacapaiantw1 = new DataCapaianTw1Model();
        $this->datacapaiantw2 = new DataCapaianTw2Model();
        $this->datacapaiantw3 = new DataCapaianTw3Model();
        $this->datacapaiantw4 = new DataCapaianTw4Model();
        $this->dataqueryiku = new DataQueryIKUModel();
        $this->dataformcapaianiku = new DataFormCapaianIKUModel();
        $this->datacapaianiku = new DataCapaianIKUModel();
        $this->dataquerymanageiku = new DataQueryManageIKUModel();
        $this->datatahunanggaran = new DataTahunAnggaranModel();
        $this->ModelLogin = new ModelLogin();
        $this->ModelTw1 = new ModelTw1();
    }

    public function User(): string
    {
        session()->get('log', true);
        session()->get('id');
        session()->get('username');
        session()->get('password');
        session()->get('level');
        session()->get('pengguna');
        session()->get('tahun');
        session()->get('sasaran_kegiatan');
        session()->get('nama_iku');
        $data = [
            'title' => 'Home - IKU',
            'nama' => 'Siti',
            'level' => 'User',
        ];
        return view('/user/User', $data);
    }

    public function DataIKU(): string
    {
        $dataiku = $this->datacapaianiku->findAll();
        $data = [
            'title' => 'Home - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku
        ];

        // $db = \Config\Database::connect();
        // $dataiku = $db->query("SELECT * FROM dataiku");
        // foreach ($dataiku->getResultArray() as $row);

        return view('/user/dataiku', $data);
    }

    public function Laporan(): string
    {
        $data = [
            'title' => 'Home - IKU',
            'nama' => 'Siti',
            'level' => 'User',
        ];
        return view('/user/laporan', $data);
    }

    public function UbahTA($id)
    {
        $dataiku = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'iku' => $this->datausermodel->find($id),
            'dataiku' => $dataiku
        ];
        return view('/user/ubahta', $data);
    }

    public function Capaian_Tw1(): string
    {
        $dataiku = $this->datacapaiantw1->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku
        ];
        return view('/user/capaiantw1', $data);
    }

    public function CreateTw1(): string
    {
        $dataikk = $this->dataikkmodel->findAll();
        $dataiku = $this->dataikumodel->findAll();
        $datacapaiantw1 = $this->datacapaiantw1->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataikk' => $dataikk,
            'dataiku' => $dataiku,
            'datacapaiantw1' => $datacapaiantw1,
            'datamanage' => $datamanage
        ];
        return view('/user/createcapaiantw1', $data);
    }

    public function TW1Save()
    {
        $this->datacapaiantw1->save([
            'id_ikk' => $this->request->getVar('id_ikk'),
            'progres_kegiatan_tw1' => $this->request->getVar('progres_kegiatan_tw1'),
            'kendala_permasalahan_tw1' => $this->request->getVar('kendala_permasalahan_tw1'),
            'strategi_tidak_lanjut_tw1' => $this->request->getVar('strategi_tidak_lanjut_tw1'),
            'link_bukti_dukung_tw1' => $this->request->getVar('link_bukti_dukung_tw1'),
        ]);
        $id_manage_ikk = $this->request->getPost('id_ikk');
        $check = $this->ModelTw1->tw1($id_manage_ikk);
        if ($check) {
            session()->set('id_manage_ikk', $check['id_manage_ikk']);
            session()->set('nama_ikk', $check['nama_ikk']);
            session()->set('sasaran_kegiatan', $check['sasaran_kegiatan']);
            session()->set('nama_iku', $check['nama_iku']);
            session()->setFlashdata('Message', 'Data Berhasil Ditambahkan Berhasil');
            return redirect()->to('/RedirectTw1Edit');
        } else {
            session()->setFlashdata('Message', 'Data Gagal Ditambahkan');
            return redirect()->to('/RedirectDeleteCapaian1');
        }
        $dataiku = $this->datacapaiantw1->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return view('/user/capaiantw1', $data);
    }

    public function TW2Save()
    {
        $this->datacapaiantw2->save([
            'id_ikk' => $this->request->getVar('id_ikk'),
            'progres_kegiatan_tw2' => $this->request->getVar('progres_kegiatan_tw2'),
            'kendala_permasalahan_tw2' => $this->request->getVar('kendala_permasalahan_tw2'),
            'strategi_tidak_lanjut_tw2' => $this->request->getVar('strategi_tidak_lanjut_tw2'),
            'link_bukti_dukung_tw2' => $this->request->getVar('link_bukti_dukung_tw2'),
        ]);
        $id_manage_ikk = $this->request->getPost('id_ikk');
        $check = $this->ModelTw1->tw1($id_manage_ikk);
        if ($check) {
            session()->set('id_manage_ikk', $check['id_manage_ikk']);
            session()->set('nama_ikk', $check['nama_ikk']);
            session()->set('sasaran_kegiatan', $check['sasaran_kegiatan']);
            session()->set('nama_iku', $check['nama_iku']);
            session()->setFlashdata('Message', 'Data Berhasil Ditambahkan Berhasil');
            return redirect()->to('/RedirectTw2Edit');
        } else {
            session()->setFlashdata('Message', 'Data Gagal Ditambahkan');
            return redirect()->to('/RedirectDeleteCapaian2');
        }
        $dataiku = $this->datacapaiantw2->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return view('/user/capaiantw2', $data);
    }

    public function TW3Save()
    {
        $this->datacapaiantw3->save([
            'id_ikk' => $this->request->getVar('id_ikk'),
            'progres_kegiatan_tw3' => $this->request->getVar('progres_kegiatan_tw3'),
            'kendala_permasalahan_tw3' => $this->request->getVar('kendala_permasalahan_tw3'),
            'strategi_tidak_lanjut_tw3' => $this->request->getVar('strategi_tidak_lanjut_tw3'),
            'link_bukti_dukung_tw3' => $this->request->getVar('link_bukti_dukung_tw3'),
        ]);
        $id_manage_ikk = $this->request->getPost('id_ikk');
        $check = $this->ModelTw1->tw1($id_manage_ikk);
        if ($check) {
            session()->set('id_manage_ikk', $check['id_manage_ikk']);
            session()->set('nama_ikk', $check['nama_ikk']);
            session()->set('sasaran_kegiatan', $check['sasaran_kegiatan']);
            session()->set('nama_iku', $check['nama_iku']);
            session()->setFlashdata('Message', 'Data Berhasil Ditambahkan Berhasil');
            return redirect()->to('/RedirectTw3Edit');
        } else {
            session()->setFlashdata('Message', 'Data Gagal Ditambahkan');
            return redirect()->to('/RedirectDeleteCapaian3');
        }
        $dataiku = $this->datacapaiantw3->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return view('/user/capaiantw3', $data);
    }

    public function TW4Save()
    {
        $this->datacapaiantw4->save([
            'id_ikk' => $this->request->getVar('id_ikk'),
            'progres_kegiatan_tw4' => $this->request->getVar('progres_kegiatan_tw4'),
            'kendala_permasalahan_tw4' => $this->request->getVar('kendala_permasalahan_tw4'),
            'strategi_tidak_lanjut_tw4' => $this->request->getVar('strategi_tidak_lanjut_tw4'),
            'link_bukti_dukung_tw4' => $this->request->getVar('link_bukti_dukung_tw4'),
        ]);
        $id_manage_ikk = $this->request->getPost('id_ikk');
        $check = $this->ModelTw1->tw1($id_manage_ikk);
        if ($check) {
            session()->set('id_manage_ikk', $check['id_manage_ikk']);
            session()->set('nama_ikk', $check['nama_ikk']);
            session()->set('sasaran_kegiatan', $check['sasaran_kegiatan']);
            session()->set('nama_iku', $check['nama_iku']);
            session()->setFlashdata('Message', 'Data Berhasil Ditambahkan Berhasil');
            return redirect()->to('/RedirectTw4Edit');
        } else {
            session()->setFlashdata('Message', 'Data Gagal Ditambahkan');
            return redirect()->to('/RedirectDeleteCapaian4');
        }
        $dataiku = $this->datacapaiantw4->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return view('/user/capaiantw4', $data);
    }


    public function RedirectTw1Edit(): string
    {
        $datamanage = $this->datamanageikumodel->findAll();
        $dataiku = $this->datacapaiantw1->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
            'datamanage' => $datamanage
        ];
        return view('/user/redirecttw1edit', $data);
    }

    public function RedirectTw2Edit(): string
    {
        $datamanage = $this->datamanageikumodel->findAll();
        $dataiku = $this->datacapaiantw2->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
            'datamanage' => $datamanage
        ];
        return view('/user/redirecttw2edit', $data);
    }

    public function RedirectTw3Edit(): string
    {
        $datamanage = $this->datamanageikumodel->findAll();
        $dataiku = $this->datacapaiantw3->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
            'datamanage' => $datamanage
        ];
        return view('/user/redirecttw3edit', $data);
    }

    public function RedirectTw4Edit(): string
    {
        $datamanage = $this->datamanageikumodel->findAll();
        $dataiku = $this->datacapaiantw4->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
            'datamanage' => $datamanage
        ];
        return view('/user/redirecttw4edit', $data);
    }

    public function RedirectTw1($id): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $datacapaian = $this->datacapaiantw1->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'capaian' => $this->datacapaiantw1->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datamanage' => $datamanage
        ];
        return view('/user/redirecttw1', $data);
    }

    public function RedirectTw2($id): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $datacapaian = $this->datacapaiantw2->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'capaian' => $this->datacapaiantw2->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datamanage' => $datamanage
        ];
        return view('/user/redirecttw2', $data);
    }

    public function RedirectTw3($id): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $datacapaian = $this->datacapaiantw3->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'capaian' => $this->datacapaiantw3->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datamanage' => $datamanage
        ];
        return view('/user/redirecttw3', $data);
    }

    public function RedirectTw4($id): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $datacapaian = $this->datacapaiantw4->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'capaian' => $this->datacapaiantw4->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datamanage' => $datamanage
        ];
        return view('/user/redirecttw4', $data);
    }

    public function RedirectTw1Save($id)
    {
        $this->datacapaiantw1->save([
            'id_capaian1' => $id,
            'id_manage_ikk' => $this->request->getVar('id_manage_ikk'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_sasaran_kegiatan' => $this->request->getVar('nama_sasaran_kegiatan'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambah');
        $dataiku = $this->datacapaiantw1->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectTw1Session');
    }

    public function RedirectTw2Save($id)
    {
        $this->datacapaiantw2->save([
            'id_capaian2' => $id,
            'id_manage_ikk' => $this->request->getVar('id_manage_ikk'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_sasaran_kegiatan' => $this->request->getVar('nama_sasaran_kegiatan'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambah');
        $dataiku = $this->datacapaiantw2->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectTw2Session');
    }

    public function RedirectTw3Save($id)
    {
        $this->datacapaiantw3->save([
            'id_capaian3' => $id,
            'id_manage_ikk' => $this->request->getVar('id_manage_ikk'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_sasaran_kegiatan' => $this->request->getVar('nama_sasaran_kegiatan'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambah');
        $dataiku = $this->datacapaiantw3->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectTw3Session');
    }

    public function RedirectTw4Save($id)
    {
        $this->datacapaiantw4->save([
            'id_capaian4' => $id,
            'id_manage_ikk' => $this->request->getVar('id_manage_ikk'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_sasaran_kegiatan' => $this->request->getVar('nama_sasaran_kegiatan'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambah');
        $dataiku = $this->datacapaiantw4->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectTw4Session');
    }

    public function RedirectTw1Session()
    {
        session()->remove('nama_ikk');
        session()->remove('sasaran_kegiatan');
        session()->remove('nama_iku');
        session()->setFlashdata('Message', 'Data Berhasil Ditambah');
        return redirect()->to('/RedirectDeleteCapaian1');
    }

    public function RedirectTw2Session()
    {
        session()->remove('nama_ikk');
        session()->remove('sasaran_kegiatan');
        session()->remove('nama_iku');
        session()->setFlashdata('Message', 'Data Berhasil Ditambah');
        return redirect()->to('/RedirectDeleteCapaian2');
    }

    public function RedirectTw3Session()
    {
        session()->remove('nama_ikk');
        session()->remove('sasaran_kegiatan');
        session()->remove('nama_iku');
        session()->setFlashdata('Message', 'Data Berhasil Ditambah');
        return redirect()->to('/RedirectDeleteCapaian3');
    }

    public function RedirectTw4Session()
    {
        session()->remove('nama_ikk');
        session()->remove('sasaran_kegiatan');
        session()->remove('nama_iku');
        session()->setFlashdata('Message', 'Data Berhasil Ditambah');
        return redirect()->to('/RedirectDeleteCapaian4');
    }

    public function Capaian_Tw2(): string
    {
        $dataiku = $this->datacapaiantw2->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return view('/user/capaiantw2', $data);
    }

    public function CreateTw2(): string
    {
        $dataikk = $this->dataikkmodel->findAll();
        $dataiku = $this->dataikumodel->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataikk' => $dataikk,
            'dataiku' => $dataiku,
            'datamanage' => $datamanage
        ];
        return view('/user/createcapaiantw2', $data);
    }


    public function Capaian_Tw3(): string
    {
        $dataiku = $this->datacapaiantw3->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return view('/user/capaiantw3', $data);
    }

    public function CreateTw3(): string
    {
        $dataikk = $this->dataikkmodel->findAll();
        $dataiku = $this->dataikumodel->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataikk' => $dataikk,
            'dataiku' => $dataiku,
            'datamanage' => $datamanage
        ];
        return view('/user/createcapaiantw3', $data);
    }

    public function Capaian_Tw4(): string
    {
        $dataiku = $this->datacapaiantw4->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return view('/user/capaiantw4', $data);
    }

    public function CreateTw4(): string
    {
        $dataikk = $this->dataikkmodel->findAll();
        $dataiku = $this->dataikumodel->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataikk' => $dataikk,
            'dataiku' => $dataiku,
            'datamanage' => $datamanage
        ];
        return view('/user/createcapaiantw4', $data);
    }


    public function CreateDataIKU(): string
    {
        $dataikk = $this->dataikkmodel->findAll();
        $dataiku = $this->dataikumodel->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataikk' => $dataikk,
            'dataiku' => $dataiku
        ];
        return view('/user/createdataiku', $data);
    }

    public function DataIKUSave()
    {
        $this->datacapaianiku->save([
            'progres_kegiatan' => $this->request->getVar('progres_kegiatan'),
            'kendala_permasalahan' => $this->request->getVar('kendala_permasalahan'),
            'strategi_tidak_lanjut' => $this->request->getVar('strategi_tidak_lanjut'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambahkan');
        $dataiku = $this->datacapaianiku->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return view('/user/dataiku', $data);
    }

    public function LaporanTW1(): string
    {
        $datatw1 = $this->datacapaiantw1->findAll();
        $data = [
            'title' => 'Home - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'tw1' => $datatw1
        ];
        return view('/user/laporantw1', $data);
    }

    public function LaporanTW2(): string
    {
        $datatw2 = $this->datacapaiantw2->findAll();
        $data = [
            'title' => 'Home - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'tw2' => $datatw2
        ];
        return view('/user/laporantw2', $data);
    }

    public function LaporanTW3(): string
    {
        $datatw3 = $this->datacapaiantw3->findAll();
        $data = [
            'title' => 'Home - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'tw3' => $datatw3
        ];
        return view('/user/laporantw3', $data);
    }

    public function LaporanTW4(): string
    {
        $datatw4 = $this->datacapaiantw4->findAll();
        $data = [
            'title' => 'Home - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'tw4' => $datatw4
        ];
        return view('/user/laporantw4', $data);
    }

    public function EditCapaian1($id): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $datacapaian = $this->datacapaiantw1->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'capaian' => $this->datacapaiantw1->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datamanage' => $datamanage
        ];
        return view('/user/editcapaian1', $data);
    }

    public function CapaianUpdate1($id)
    {
        $this->datacapaiantw1->save([
            'id_capaian1' => $id,
            'id_ikk' => $this->request->getVar('id_ikk'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_sasaran_kegiatan' => $this->request->getVar('sasaran_kegiatan'),
            'progres_kegiatan_tw1' => $this->request->getVar('progres_kegiatan_tw1'),
            'kendala_permasalahan_tw1' => $this->request->getVar('kendala_permasalahan_tw1'),
            'strategi_tidak_lanjut_tw1' => $this->request->getVar('strategi_tidak_lanjut_tw1'),
            'link_bukti_dukung_tw1' => $this->request->getVar('link_bukti_dukung_tw1'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->datacapaiantw1->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteCapaian1');
    }

    public function DeleteCapaian1($id)
    {
        $this->datacapaiantw1->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteCapaian1');
    }

    public function RedirectDeleteCapaian1(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/user/redirectdeletecapaian1', $data);
    }

    public function EditCapaian2($id): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $datacapaian = $this->datacapaiantw2->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'capaian' => $this->datacapaiantw2->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datamanage' => $datamanage
        ];
        return view('/user/editcapaian2', $data);
    }

    public function CapaianUpdate2($id)
    {
        $this->datacapaiantw2->save([
            'id_capaian2' => $id,
            'id_ikk' => $this->request->getVar('id_ikk'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_sasaran_kegiatan' => $this->request->getVar('sasaran_kegiatan'),
            'progres_kegiatan_tw2' => $this->request->getVar('progres_kegiatan_tw2'),
            'kendala_permasalahan_tw2' => $this->request->getVar('kendala_permasalahan_tw2'),
            'strategi_tidak_lanjut_tw2' => $this->request->getVar('strategi_tidak_lanjut_tw2'),
            'link_bukti_dukung_tw2' => $this->request->getVar('link_bukti_dukung_tw2'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->datacapaiantw2->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteCapaian2');
    }

    public function DeleteCapaian2($id)
    {
        $this->datacapaiantw2->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteCapaian2');
    }

    public function RedirectDeleteCapaian2(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/user/redirectdeletecapaian2', $data);
    }

    public function EditCapaian3($id): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $datacapaian = $this->datacapaiantw3->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'capaian' => $this->datacapaiantw3->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datamanage' => $datamanage
        ];
        return view('/user/editcapaian3', $data);
    }

    public function CapaianUpdate3($id)
    {
        $this->datacapaiantw3->save([
            'id_capaian3' => $id,
            'id_ikk' => $this->request->getVar('id_ikk'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_sasaran_kegiatan' => $this->request->getVar('sasaran_kegiatan'),
            'progres_kegiatan_tw3' => $this->request->getVar('progres_kegiatan_tw3'),
            'kendala_permasalahan_tw3' => $this->request->getVar('kendala_permasalahan_tw3'),
            'strategi_tidak_lanjut_tw3' => $this->request->getVar('strategi_tidak_lanjut_tw3'),
            'link_bukti_dukung_tw3' => $this->request->getVar('link_bukti_dukung_tw3'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->datacapaiantw3->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteCapaian3');
    }

    public function DeleteCapaian3($id)
    {
        $this->datacapaiantw3->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteCapaian3');
    }

    public function RedirectDeleteCapaian3(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/user/redirectdeletecapaian3', $data);
    }

    public function EditCapaian4($id): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $datacapaian = $this->datacapaiantw4->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'capaian' => $this->datacapaiantw4->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datamanage' => $datamanage
        ];
        return view('/user/editcapaian4', $data);
    }

    public function CapaianUpdate4($id)
    {
        $this->datacapaiantw4->save([
            'id_capaian4' => $id,
            'id_ikk' => $this->request->getVar('id_ikk'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_sasaran_kegiatan' => $this->request->getVar('sasaran_kegiatan'),
            'progres_kegiatan_tw4' => $this->request->getVar('progres_kegiatan_tw4'),
            'kendala_permasalahan_tw4' => $this->request->getVar('kendala_permasalahan_tw4'),
            'strategi_tidak_lanjut_tw4' => $this->request->getVar('strategi_tidak_lanjut_tw4'),
            'link_bukti_dukung_tw4' => $this->request->getVar('link_bukti_dukung_tw4'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->datacapaiantw4->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteCapaian4');
    }

    public function DeleteCapaian4($id)
    {
        $this->datacapaiantw4->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteCapaian4');
    }

    public function RedirectDeleteCapaian4(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/user/redirectdeletecapaian4', $data);
    }

    public function EditCapaianIKU($id): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $datacapaian = $this->datacapaianiku->findAll();
        $model = new DataQueryManageIKUModel;
        $datamanage = $model->get();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'capaian' => $this->datacapaianiku->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datamanage' => $datamanage
        ];
        return view('/user/editcapaianiku', $data);
    }

    public function CapaianIKUUpdate($id)
    {
        $this->datacapaianiku->save([
            'id_capaian_iku' => $id,
            'progres_kegiatan' => $this->request->getVar('progres_kegiatan'),
            'kendala_permasalahan' => $this->request->getVar('kendala_permasalahan'),
            'strategi_tidak_lanjut' => $this->request->getVar('strategi_tidak_lanjut'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'nama_iku' => $this->request->getVar('nama_iku'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->datacapaianiku->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteCapaianIKU');
    }

    public function DeleteCapaianIKU($id)
    {
        $this->datacapaianiku->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteCapaianIKU');
    }

    public function RedirectDeleteCapaianIKU(): string
    {
        $datauser = $this->datacapaianiku->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/user/redirectdeletecapaianiku', $data);
    }

    public function RedirectUbahTA(): string
    {
        $datauser = $this->datacapaianiku->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/user/redirectubahta', $data);
    }
    public function RedirectUbahTA2(): string
    {
        $datauser = $this->datacapaianiku->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/user/redirectubahta2', $data);
    }
    public function RedirectTA(): string
    {
        $datauser = $this->datacapaianiku->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/user/redirectta', $data);
    }

    public function SelectTA(): string
    {
        $datauser = $this->datacapaianiku->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser,
        ];
        return view('/user/selectta', $data);
    }

    public function UbahTAUpdate($id)
    {
        $this->datausermodel->save([
            'id' => $id,
            'tahun' => $this->request->getVar('tahun'),
        ]);
        $tahun = $this->request->getPost('tahun');
        $check = $this->ModelLogin->tahun($tahun);
        if ($check) {
            session()->set('log', true);
            session()->set('tahun', $check['tahun']);
            session()->setFlashdata('Message', 'Login Berhasil');
            return redirect()->to('/RedirectUbahTA');
        } else {
            session()->setFlashdata('Message', 'Login Gagal');
            return redirect()->to('/RedirectLogin');
        }
        $dataiku = $this->datausermodel->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
    }
}

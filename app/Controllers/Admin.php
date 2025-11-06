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
use App\Models\DataTahunAnggaranModel;

class Admin extends BaseController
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
    protected $datatahunanggaran;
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
        $this->datatahunanggaran = new DataTahunAnggaranModel();
    }

    public function Admin(): string
    {
        session()->get('log', true);
        session()->get('id');
        session()->get('username');
        session()->get('password');
        session()->get('level');
        session()->get('pengguna');
        session()->get('tahun');
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
        ];
        return view('/admin/admin', $data);
    }

    public function IKK(): string
    {
        $datauser = $this->dataikkmodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser,
        ];
        return view('/admin/ikk', $data);
    }

    public function ManageUser(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'pengguna' => 'Aktif',
            'datauser' => $datauser
        ];
        return view('/admin/manageuser', $data);
    }

    public function FormIKU(): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataiku' => $dataiku
        ];
        return view('/admin/formiku', $data);
    }

    public function Sasaran_Kegiatan(): string
    {
        $datasasaran = $this->datasasaranmodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataiku' => $datasasaran
        ];
        return view('/admin/sasaran_kegiatan', $data);
    }

    public function ManageIKU(): string
    {
        $dataiku = $this->datamanageikumodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataiku' => $dataiku
        ];
        return view('/admin/manageiku', $data);
    }

    public function CreateFormIKU(): string
    {
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
        ];
        return view('/admin/createformiku', $data);
    }

    public function CreateIKU(): string
    {
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
        ];
        return view('/admin/createiku', $data);
    }

    public function IKUSave()
    {
        $this->dataikumodel->save([
            'nama_iku' => $this->request->getVar('nama_iku'),
            'sasaran_kegiatan' => $this->request->getVar('sasaran_kegiatan'),
            'ika' => $this->request->getVar('ika'),
            'target_perjanjian_kinerja' => $this->request->getVar('target_perjanjian_kinerja'),
            'tw1' => $this->request->getVar('tw1'),
            'tw2' => $this->request->getVar('tw2'),
            'tw3' => $this->request->getVar('tw3'),
            'tw4' => $this->request->getVar('tw4'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambahkan');
        $dataiku = $this->dataikumodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataiku' => $dataiku
        ];
        return view('/admin/manageiku', $data);
    }

    public function DeleteIKU($id)
    {
        $this->datamanageikumodel->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteIKU');
    }

    public function RedirectDeleteIKU(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/admin/redirectdeleteiku', $data);
    }

    public function DeleteFormIKU($id)
    {
        $this->dataikumodel->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteFormIKU');
    }

    public function RedirectDeleteFormIKU(): string
    {
        $datauser = $this->dataikumodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/admin/redirectdeleteformiku', $data);
    }

    public function EditIKU($id)
    {
        $dataiku = $this->datamanageikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $dataiku2 = $this->dataikumodel->findAll();
        $datasasaran = $this->datasasaranmodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'iku' => $this->datamanageikumodel->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'user' => $datauser,
            'dataiku2' => $dataiku2,
            'datasasaran' => $datasasaran,
        ];
        return view('/admin/editiku', $data);
    }

    public function IKUUpdate($id)
    {
        $this->dataformcapaianiku->save([
            'id' => $id,
            'progress_kegiatan' => $this->request->getVar('progress_kegiatan'),
            'kendala_permasalahan' => $this->request->getVar('kendala_permasalahan'),
            'strategi_tidak_lanjut' => $this->request->getVar('strategi_tidak_lanjut'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->dataformcapaianiku->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteIKU');
    }

    public function CreateUser(): string
    {
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
        ];
        return view('/admin/createuser', $data);
    }

    public function UserSave()
    {
        $this->datausermodel->save([
            'username' => $this->request->getVar('username'),
            'password' => $this->request->getVar('password'),
            'level' => $this->request->getVar('level'),
            'pengguna' => $this->request->getVar('pengguna'),
            'tahun' => $this->request->getVar('tahun'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambahkan');
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'pengguna' => 'Aktif',
            'datauser' => $datauser
        ];
        return view('/admin/manageuser', $data);
    }

    public function DeleteUser($id)
    {
        $this->datausermodel->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteUser');
    }

    public function RedirectDeleteUser(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/admin/redirectdeleteuser', $data);
    }

    public function IKUFormSave()
    {
        $this->dataikumodel->save([
            'nama_iku' => $this->request->getVar('nama_iku'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambahkan');
        $dataiku = $this->dataikumodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataiku' => $dataiku
        ];
        return view('/admin/FormIKU', $data);
    }

    public function CreateSasaran(): string
    {
        $dataiku = $this->dataikumodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataiku' => $dataiku
        ];
        return view('/admin/createsasaran', $data);
    }

    public function SasaranSave()
    {
        $this->datasasaranmodel->save([
            'nama_sasaran_kegiatan' => $this->request->getVar('nama_sasaran_kegiatan'),
            'nama_iku' => $this->request->getVar('nama_iku'), 'id_iku' => $this->request->getVar('id_iku'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambahkan');
        $dataiku = $this->datasasaranmodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataiku' => $dataiku
        ];
        return view('/admin/sasaran_kegiatan', $data);
    }

    public function CreateIKK(): string
    {
        $dataikk = $this->datasasaranmodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataikk' => $dataikk
        ];
        return view('/admin/createikk', $data);
    }

    public function CreateManageIKU(): string
    {
        $dataikk = $this->dataikkmodel->findAll();
        $datasasaran = $this->datasasaranmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $dataiku = $this->dataikumodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'datasasaran' => $datasasaran,
            'dataiku' => $dataiku,
        ];
        return view('/admin/createmanageiku', $data);
    }

    public function IKKSave()
    {
        $this->dataikkmodel->save([
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'id_sasaran' => $this->request->getVar('id_sasaran'),
            'nama_sasaran_kegiatan' => $this->request->getVar('nama_sasaran_kegiatan'),
            'satuan' => $this->request->getVar('satuan'),
            'target_tahun' => $this->request->getVar('target_tahun'),
            'target_tw1' => $this->request->getVar('target_tw1'),
            'target_tw2' => $this->request->getVar('target_tw2'),
            'target_tw3' => $this->request->getVar('target_tw3'),
            'target_tw4' => $this->request->getVar('target_tw4'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambahkan');
        $datauser = $this->dataikkmodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser,
        ];
        return view('/admin/ikk', $data);
    }

    public function ManageIKUSave()
    {
        $this->datamanageikumodel->save([
            'nama_user' => $this->request->getVar('nama_user'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'sasaran_kegiatan' => $this->request->getVar('sasaran_kegiatan'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'tahun' => $this->request->getVar('tahun'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambahkan');
        $dataiku = $this->datamanageikumodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'dataiku' => $dataiku,
        ];
        return view('/admin/manageiku', $data);
    }


    public function CreateDataIKU2(): string
    {
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
        ];
        return view('/admin/createdataiku', $data);
    }

    public function DataIKUSave2()
    {
        $this->dataformcapaianiku->save([
            'progress_kegiatan' => $this->request->getVar('progress_kegiatan'),
            'kendala_permasalahan' => $this->request->getVar('kendala_permasalahan'),
            'strategi_tidak_lanjut' => $this->request->getVar('strategi_tidak_lanjut'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Ditambahkan');
        $dataiku = $this->dataformcapaianiku->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return view('/admin/manageiku', $data);
    }

    public function DeleteSasaran($id)
    {
        $this->datasasaranmodel->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteSasaran');
    }

    public function RedirectDeleteSasaran(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/admin/redirectdeletesasaran', $data);
    }

    public function DeleteIKK($id)
    {
        $this->dataikkmodel->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteIKK');
    }

    public function RedirectDeleteIKK(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/admin/redirectdeleteikk', $data);
    }

    public function DeleteManageIKU($id)
    {
        $this->dataikkmodel->delete($id);
        session()->setFlashdata('Message', 'Data Berhasil Dihapus');
        return redirect()->to('/RedirectDeleteManageIKU');
    }

    public function RedirectDeleteManageIKU(): string
    {
        $datauser = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'datauser' => $datauser
        ];
        return view('/admin/redirectdeletemanageiku', $data);
    }

    public function EditUser($id)
    {
        $dataiku = $this->datausermodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'iku' => $this->datausermodel->find($id),
            'dataiku' => $dataiku
        ];
        return view('/admin/edituser', $data);
    }

    public function UserUpdate($id)
    {
        $this->datausermodel->save([
            'id' => $id,
            'username' => $this->request->getVar('username'),
            'password' => $this->request->getVar('password'),
            'level' => $this->request->getVar('level'),
            'pengguna' => $this->request->getVar('pengguna'),
            'tahun' => $this->request->getVar('tahun'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->datausermodel->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteUser');
    }

    public function EditFormIKU($id)
    {
        $dataiku = $this->dataikumodel->findAll($id);
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'iku' => $this->dataikumodel->find($id),
            'dataiku' => $dataiku
        ];
        return view('/admin/editformiku', $data);
    }

    public function FormIKUUpdate($id)
    {
        $this->dataikumodel->save([
            'id_iku' => $id,
            'nama_iku' => $this->request->getVar('nama_iku'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->dataikumodel->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteFormIKU');
    }

    public function EditSasaran($id)
    {
        $dataiku = $this->datasasaranmodel->findAll();
        $datauser = $this->dataikumodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'iku' => $this->datasasaranmodel->find($id),
            'dataiku' => $dataiku,
            'datauser' => $datauser
        ];
        return view('/admin/editsasaran', $data);
    }

    public function SasaranUpdate($id)
    {
        $this->datasasaranmodel->save([
            'id_sasaran' => $id,
            'nama_sasaran_kegiatan' => $this->request->getVar('nama_sasaran_kegiatan'),
            'nama_iku' => $this->request->getVar('nama_iku'), 'id_iku' => $this->request->getVar('id_iku'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->datasasaranmodel->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteSasaran');
    }

    public function EditIKK($id)
    {
        $dataiku = $this->dataikkmodel->findAll();
        $dataikk = $this->datasasaranmodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'iku' => $this->dataikkmodel->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
        ];
        return view('/admin/editikk', $data);
    }

    public function IKKUpdate($id)
    {
        $this->dataikkmodel->save([
            'id_ikk' => $id,
            'nama_iku' => $this->request->getVar('nama_iku'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'id_sasaran' => $this->request->getVar('id_sasaran'),
            'nama_sasaran_kegiatan' => $this->request->getVar('nama_sasaran_kegiatan'),
            'satuan' => $this->request->getVar('satuan'),
            'target_tahun' => $this->request->getVar('target_tahun'),
            'target_tw1' => $this->request->getVar('target_tw1'),
            'target_tw2' => $this->request->getVar('target_tw2'),
            'target_tw3' => $this->request->getVar('target_tw3'),
            'target_tw4' => $this->request->getVar('target_tw4'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->dataikkmodel->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteIKK');
    }
    public function EditManageIKU($id)
    {
        $dataiku = $this->datamanageikumodel->findAll();
        $dataikk = $this->dataikkmodel->findAll();
        $datauser = $this->datausermodel->findAll();
        $dataiku2 = $this->dataikumodel->findAll();
        $datasasaran = $this->datasasaranmodel->findAll();
        $data = [
            'title' => 'Admin - IKU',
            'nama' => 'Siti',
            'level' => 'Admin',
            'iku' => $this->dataikkmodel->find($id),
            'dataiku' => $dataiku,
            'dataikk' => $dataikk,
            'datauser' => $datauser,
            'dataiku2' => $dataiku2,
            'datasasaran' => $datasasaran,
        ];
        return view('/admin/editmanageiku', $data);
    }
    public function ManageIKUUpdate($id)
    {
        $this->datamanageikumodel->save([
            'id_manage_ikk' => $id,
            'nama_user' => $this->request->getVar('nama_user'),
            'nama_ikk' => $this->request->getVar('nama_ikk'),
            'sasaran_kegiatan' => $this->request->getVar('sasaran_kegiatan'),
            'nama_iku' => $this->request->getVar('nama_iku'),
            'tahun' => $this->request->getVar('tahun'),
        ]);
        session()->setFlashdata('Message', 'Data Berhasil Diubah');
        $dataiku = $this->datamanageikumodel->findAll();
        $data = [
            'title' => 'User - IKU',
            'nama' => 'Siti',
            'level' => 'User',
            'dataiku' => $dataiku,
        ];
        return redirect()->to('/RedirectDeleteManageIKU');
    }
}

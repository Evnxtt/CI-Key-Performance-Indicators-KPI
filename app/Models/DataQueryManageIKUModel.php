<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

class DataQueryManageIKUModel extends Model
{
    protected $table      = 'manage_ikk';
    protected $primaryKey = 'id_manage_ikk';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id_manage_ikk', 'nama_user', 'nama_ikk', 'sasaran_kegiatan', 'nama_iku', 'tahun'];

    public function __construct()
    {
        $this->db = db_connect();
    }
    public function get()
    {
        session()->get('log', true);
        session()->get('username');
        session()->get('password');
        session()->get('level');
        session()->get('pengguna');
        session()->get('tahun');
        $builder = $this->db->table('manage_ikk');
        $query = $builder->getWhere(['nama_user' => session()->get('username'), 'tahun' => session()->get('tahun')]);
        return $query;
    }
}

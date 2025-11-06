<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

class DataJoinManageIKU extends Model
{
    protected $table      = 'manage_ikk';
    protected $primaryKey = 'id_manage_ikk';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['nama_user', 'nama_ikk', 'sasaran_kegiatan', 'nama_iku', 'tahun'];

    public function __construct()
    {
        $this->db = db_connect();
    }
    public function getjoin()
    {
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseBuilder;

class DataUserModel extends Model
{
    protected $db;
    protected $table      = 'login';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['username', 'password', 'level', 'pengguna', 'ikk', 'sasaran_kegiatan', 'nama_iku', 'tahun'];
}

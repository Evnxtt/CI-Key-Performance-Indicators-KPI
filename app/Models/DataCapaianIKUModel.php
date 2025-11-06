<?php

namespace App\Models;

use CodeIgniter\Model;

class DataCapaianIKUModel extends Model
{
    protected $table      = 'capaian_iku';
    protected $primaryKey = 'id_capaian_iku';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['data_capaian', 'progres_kegiatan', 'kendala_permasalahan', 'strategi_tidak_lanjut', 'nama_ikk', 'nama_iku'];
}

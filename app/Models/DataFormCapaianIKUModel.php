<?php

namespace App\Models;

use CodeIgniter\Model;

class DataFormCapaianIKUModel extends Model
{
    protected $table      = 'form_capaian_iku';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['progress_kegiatan', 'kendala_permasalahan', 'strategi_tidak_lanjut'];
}

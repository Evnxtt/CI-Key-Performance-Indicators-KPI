<?php

namespace App\Models;

use CodeIgniter\Model;

class DataIKKModel extends Model
{
    protected $table      = 'ikk';
    protected $primaryKey = 'id_ikk';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['nama_ikk', 'nama_iku', 'id_sasaran', 'nama_sasaran_kegiatan', 'satuan', 'target_tahun', 'target_tw1', 'target_tw2', 'target_tw3' . 'target_tw4'];
}

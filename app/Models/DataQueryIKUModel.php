<?php

namespace App\Models;

use CodeIgniter\Model;

class DataQueryIKUModel extends Model
{
    protected $table      = 'query_dataiku';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['nama_iku', 'nama_sasaran_kegiatan', 'nama_ikk	', 'id_capaian1', 'id_capaian2', 'id_capaian3', 'id_capaian4'];
}

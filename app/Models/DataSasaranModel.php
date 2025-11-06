<?php

namespace App\Models;

use CodeIgniter\Model;

class DataSasaranModel extends Model
{
    protected $table      = 'sasaran_kegiatan';
    protected $primaryKey = 'id_sasaran';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['nama_sasaran_kegiatan', 'nama_iku', 'id_iku',];
}

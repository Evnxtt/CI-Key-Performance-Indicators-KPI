<?php

namespace App\Models;

use CodeIgniter\Model;

class DataTahunAnggaranModel extends Model
{
    protected $table      = 'tahun_anggaran';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['tahun_anggaran'];
}

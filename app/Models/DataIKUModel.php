<?php

namespace App\Models;

use CodeIgniter\Model;

class DataIKUModel extends Model
{
    protected $table      = 'dataiku';
    protected $primaryKey = 'id_iku';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['nama_iku'];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class DataCapaianTw2Model extends Model
{
    protected $table      = 'capaian_tw2';
    protected $primaryKey = 'id_capaian2';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id_ikk', 'progres_kegiatan_tw2', 'kendala_permasalahan_tw2', 'strategi_tidak_lanjut_tw2', 'link_bukti_dukung_tw2', 'nama_ikk', 'nama_iku', 'nama_sasaran_kegiatan'];
}

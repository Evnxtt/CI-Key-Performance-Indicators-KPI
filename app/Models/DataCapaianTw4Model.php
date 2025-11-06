<?php

namespace App\Models;

use CodeIgniter\Model;

class DataCapaianTw4Model extends Model
{
    protected $table      = 'capaian_tw4';
    protected $primaryKey = 'id_capaian4';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id_ikk', 'progres_kegiatan_tw4', 'kendala_permasalahan_tw4', 'strategi_tidak_lanjut_tw4', 'link_bukti_dukung_tw4', 'nama_ikk', 'nama_iku', 'nama_sasaran_kegiatan'];
}

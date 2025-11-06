<?php

namespace App\Models;

use CodeIgniter\Model;

class DataCapaianTw3Model extends Model
{
    protected $table      = 'capaian_tw3';
    protected $primaryKey = 'id_capaian3';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id_ikk', 'progres_kegiatan_tw3', 'kendala_permasalahan_tw3', 'strategi_tidak_lanjut_tw3', 'link_bukti_dukung_tw3', 'nama_ikk', 'nama_iku', 'nama_sasaran_kegiatan'];
}

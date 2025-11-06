<?php

namespace App\Models;

use CodeIgniter\Model;

class DataCapaianTw1Model extends Model
{
    protected $table      = 'capaian_tw1';
    protected $primaryKey = 'id_capaian1';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id_ikk', 'progres_kegiatan_tw1', 'kendala_permasalahan_tw1', 'strategi_tidak_lanjut_tw1', 'link_bukti_dukung_tw1', 'nama_ikk', 'nama_iku', 'nama_sasaran_kegiatan'];
}

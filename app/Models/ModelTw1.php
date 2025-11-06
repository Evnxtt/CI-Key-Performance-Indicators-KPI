<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelTw1 extends Model
{

    public function tw1($id_manage_ikk)
    {
        return $this->db->table('manage_ikk')->where([
            'id_manage_ikk' => $id_manage_ikk,
        ])->get()->getRowArray();
    }
}

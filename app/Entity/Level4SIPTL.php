<?php

namespace App\Entity;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
class Level4SIPTL extends Model
{
    protected $table = 'ptl_level_4_siptl';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function lhp(){
        return $this->belongsTo("App\Entity\Level0", "id_lhp");
    }

    public function rekomendasi_satker(){
        return $this->belongsTo("App\Entity\Level3", "id_rekom_satker");
    }
    
    public function status_siptl(){
        return $this->belongsTo("App\Entity\StatusTL", "id_status_siptl");
    }
    
    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('id_rekom_satker', '=', $this->getAttribute('id_rekom_satker'))
            ->where('id_lhp', '=', $this->getAttribute('id_lhp'));
        return $query;
    }    

    
}
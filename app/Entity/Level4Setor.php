<?php

namespace App\Entity;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\Console\Output\Output;

class Level4Setor extends Model
{
    protected $table = 'ptl_level_4_setoran';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function lhp(){
        return $this->belongsTo("App\Entity\Level0", "id_lhp");
    }

    public function rekomendasi_satker(){
        return $this->belongsTo("App\Entity\Level3", "id_rekom_satker");
    }

    public function satker(){
        return $this->belongsTo("App\Entity\Satker", "id_satker");
    }
    
    public function status_siptl(){
        return $this->belongsTo("App\Entity\StatusTL", "id_status_siptl");
    }

    public function status_unor(){
        return $this->belongsTo("App\Entity\StatusTL", "id_status_unor");
    }
    
    public function bank(){
        return $this->belongsTo("App\Entity\Bank", "id_bank_setoran");
    }
    

 
}
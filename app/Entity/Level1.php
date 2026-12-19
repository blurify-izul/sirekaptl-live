<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Level1 extends Model
{
    protected $table = 'ptl_level_1';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function lhp(){
        return $this->belongsTo("App\Entity\Level0", "id_lhp");
    }

    public function jenis_temuan(){
        return $this->belongsTo("App\Entity\JenisTemuan", "id_jenis_temuan");
    }
}
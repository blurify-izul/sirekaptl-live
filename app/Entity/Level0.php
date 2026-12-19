<?php

namespace App\Entity;
use App\Entity\Level4;
use Illuminate\Database\Eloquent\Model;

class Level0 extends Model
{
    protected $table = 'ptl_level_0';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function jenis_lhp(){
        return $this->belongsTo("App\Entity\JenisLHP", "id_jenis_lhp");
    }
     
}
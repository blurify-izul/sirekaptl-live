<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class PTLDump extends Model
{
    protected $table = 'ptl_dump';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function lhp(){
        return $this->belongsTo("App\Entity\Level0", "nomor_lhp");
    }
}
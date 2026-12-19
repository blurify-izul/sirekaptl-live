<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Permohonan extends Model
{
    protected $table = 'ptl_1_satker';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function jenis_lhp(){
        return $this->belongsTo("App\Entity\JenisLHP", "id_jenis_lhp");
    }

    public function jenis_temuan(){
        return $this->belongsTo("App\Entity\JenisTemuan", "id_jenis_temuan");
    }

    public function satker(){
        return $this->belongsTo("App\Entity\Satker", "id_satker");
    }
    /*
    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('kode', '=', $this->getAttribute('kode'))
            ->where('id_unor', '=', $this->getAttribute('id_unor'))
            ->where('id_lokasi', '=', $this->getAttribute('id_lokasi'));
        return $query;
    }
    */
}
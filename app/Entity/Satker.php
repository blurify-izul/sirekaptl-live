<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Satker extends Model
{
    protected $table = 'satker';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function lokasi(){
        return $this->belongsTo("App\Entity\Lokasi", "id_lokasi");
    }

    public function unor(){
        return $this->belongsTo("App\Entity\Unor", "id_unor");
    }
    
    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('kode', '=', $this->getAttribute('kode'))
            ->where('id_unor', '=', $this->getAttribute('id_unor'))
            ->where('id_lokasi', '=', $this->getAttribute('id_lokasi'));
        return $query;
    }
}
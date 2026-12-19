<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Unor extends Model
{
    protected $table = 'unor';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function itjen(){
        return $this->belongsTo("App\Entity\ITJEN", "id_itjen");
    }
    
    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('kode', '=', $this->getAttribute('kode'))
            ->where('id_itjen', '=', $this->getAttribute('id_itjen'));
        return $query;
    }
}
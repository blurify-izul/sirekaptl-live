<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Lokasi extends Model
{
    protected $table = 'lokasi';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;
    
    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('kode', '=', $this->getAttribute('kode'));
        return $query;
    }
}
<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Balai extends Model
{
    protected $table = 'balai';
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
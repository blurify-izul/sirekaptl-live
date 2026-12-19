<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Bank extends Model
{
    protected $table = 'bank';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;
    
    public function jabatan(){
        return $this->belongsTo("App\Entity\Jabatan", "id_jabatan");
    }

    
    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('kode', '=', $this->getAttribute('kode'));
        return $query;
    }
}
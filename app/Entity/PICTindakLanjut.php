<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class PICTindakLanjut extends Model
{
    protected $table = 'ptl_level_4_pic';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function tl(){
        return $this->belongsTo("App\Entity\Level4", "id_ptl");
    }

    public function jabatan(){
        return $this->belongsTo("App\Entity\Jabatan", "id_jabatan");
    }

    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('id_ptl', '=', $this->getAttribute('id_ptl'));
        return $query;
    }
}
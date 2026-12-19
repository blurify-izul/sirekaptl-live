<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Level2 extends Model
{
    protected $table = 'ptl_level_2';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function lhp(){
        return $this->belongsTo("App\Entity\Level0", "id_lhp");
    }

    public function temuan(){
        return $this->belongsTo("App\Entity\Level1", "id_temuan");
    }

    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('id_temuan', '=', $this->getAttribute('id_temuan'))
            ->where('id_lhp', '=', $this->getAttribute('id_lhp'));
        return $query;
    }
}
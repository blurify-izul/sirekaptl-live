<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Approval extends Model
{
    protected $table = 'ptl_2_unor';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function permohonan(){
        return $this->belongsTo("App\Entity\Permohonan", "id_ptl_1");
    }
    
    public function status_tl(){
        return $this->belongsTo("App\Entity\StatusTL", "id_status");
    }
    
    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('id_ptl_1', '=', $this->getAttribute('id_ptl_1'));
        return $query;
    }
    
}
<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Jabatan extends Model
{
    protected $table = 'jabatan';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;
    
    public function jabatan(){
        return $this->belongsTo("App\Entity\Jabatan", "id_jabatan");
    }
}
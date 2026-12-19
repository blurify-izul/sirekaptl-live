<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class UserId extends Model
{
    protected $table = 'users';    
    protected $hidden = ['password', 'remember_token'];
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;
    
    public function direktorat(){
        return $this->belongsTo("App\Entity\Direktorat", "id_direktorat");
    }
}

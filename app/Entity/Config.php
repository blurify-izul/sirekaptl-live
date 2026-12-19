<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Config extends Model
{
    protected $table = 'config';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;
}
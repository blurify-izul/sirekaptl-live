<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class StaticStatus extends Model
{
    protected $table = 'static_status';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;
}
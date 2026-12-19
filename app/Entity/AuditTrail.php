<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class AuditTrail extends Model
{
    protected $table = 'audit_trail';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('tahun_anggaran', '=', $this->getAttribute('tahun_anggaran'))
            ->where('session_id', '=', $this->getAttribute('session_id'));
        return $query;
    }
}
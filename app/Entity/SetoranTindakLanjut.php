<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class SetoranTindakLanjut extends Model
{
    public const SKEMA_TL = [
        'setoran' => 'Setor ke Kas Negara',
        'perbaikan' => 'Addendum/Perbaikan Pekerjaan',
        'termin' => 'Pemotongan Termin',
        'dokumen' => 'Dokumen Pertanggungjawaban',
    ];

    protected $table = 'ptl_level_4_setoran';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function tl(){
        return $this->belongsTo("App\Entity\Level4", "id_ptl");
    }

    public function bank(){
        return $this->belongsTo("App\Entity\Bank", "id_bank")->withDefault(['nama' => '—']);
    }

    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getRawOriginal('id'))
            ->where('id_ptl', '=', $this->getRawOriginal('id_ptl'))
            ->where('jenis', '=', $this->getRawOriginal('jenis'));
        return $query;
    }
}
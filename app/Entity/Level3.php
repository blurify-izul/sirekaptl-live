<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
class Level3 extends Model
{
    protected $table = 'ptl_level_3';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function scopeForModuleUser($query, $user)
    {
        if ((int) $user->user_level === 2) {
            if (empty($user->id_unor)) {
                return $query->whereRaw('1 = 0');
            }
            $query->whereHas('satker', function ($satker) use ($user) {
                $satker->where('satker.id_unor', $user->id_unor);
            });
        }

        return $query;
    }

    public function lhp(){
        return $this->belongsTo("App\Entity\Level0", "id_lhp");
    }

    public function rekomendasi(){
        return $this->belongsTo("App\Entity\Level2", "id_rekomendasi");
    }

    public function satker(){
        return $this->belongsTo("App\Entity\Satker", "id_satker");
    }

    public function setoran()
    {
        return $this->hasMany(Level4Setor::class, 'id_rekom_satker');
    }

    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('id_rekomendasi', '=', $this->getAttribute('id_rekomendasi'))
            ->where('id_lhp', '=', $this->getAttribute('id_lhp'))
            ->where('id_satker', '=', $this->getAttribute('id_satker'));
        return $query;
    }
}
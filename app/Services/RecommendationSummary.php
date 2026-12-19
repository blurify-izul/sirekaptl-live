<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RecommendationSummary
{
    public static function recalculate($recommendationId)
    {
        $sum = DB::table('ptl_level_3')
            ->where('id_rekomendasi', $recommendationId)->where('is_active', 1)
            ->selectRaw('COALESCE(SUM(nilai_rekomendasi_idr),0) AS idr')
            ->selectRaw('COALESCE(SUM(nilai_rekomendasi_usd),0) AS usd')
            ->selectRaw('COALESCE(SUM(nilai_rekomendasi_eu),0) AS euro')
            ->selectRaw('COALESCE(SUM(nilai_rekomendasi_krw),0) AS krw')
            ->selectRaw('COALESCE(SUM(nilai_ss_idr),0) AS ss_idr')
            ->selectRaw('COALESCE(SUM(nilai_ss_usd),0) AS ss_usd')
            ->selectRaw('COALESCE(SUM(nilai_ss_eu),0) AS ss_euro')
            ->selectRaw('COALESCE(SUM(nilai_ss_krw),0) AS ss_krw')->first();

        DB::table('ptl_level_2')->where('id', $recommendationId)->update([
            'rekomendasi_nilai_idr' => $sum->idr, 'rekomendasi_nilai_usd' => $sum->usd,
            'rekomendasi_nilai_euro' => $sum->euro, 'rekomendasi_nilai_krw' => $sum->krw,
            'nilai_ss_idr' => $sum->ss_idr, 'nilai_ss_usd' => $sum->ss_usd,
            'nilai_ss_eu' => $sum->ss_euro, 'nilai_ss_krw' => $sum->ss_krw,
            'is_setoran' => ((float) $sum->idr + (float) $sum->usd + (float) $sum->euro + (float) $sum->krw) > 0 ? 'ya' : 'tidak',
        ]);
    }
}

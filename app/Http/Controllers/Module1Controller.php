<?php

namespace App\Http\Controllers;

use App\Entity\PTLDump;
use App\Entity\Bank;
use App\Entity\Level0;
use App\Entity\Level1;
use App\Entity\Level2;
use App\Entity\Level3;
use App\Entity\Level4;
use App\Entity\Satker;
use App\Entity\PICTindakLanjut;
use App\Entity\SetoranTindakLanjut;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class Module1Controller extends Controller
{
    public function index()
    {   
        return view('grid.gridModule1');
    }

    
    public function searchNoReff(Request $request)
    {
        $search = trim((string) $request->input('search'));
        if (mb_strlen($search) < 4) {
            return response()->json([]);
        }

        // Gunakan plot yang memiliki data TL, sama seperti kedua daftar detail.
        $data = Level3::forModuleUser(session('user'))
            ->whereIn('id', Level4::select('id_rekom_satker'))
            ->where('no_reff_idt', 'like', "%{$search}%")
            ->select('no_reff_idt')
            ->selectRaw('MAX(COALESCE(nilai_rekomendasi_idr, 0) + COALESCE(nilai_rekomendasi_usd, 0)
                + COALESCE(nilai_rekomendasi_eu, 0) + COALESCE(nilai_rekomendasi_krw, 0)) AS nominal')
            ->groupBy('no_reff_idt')
            ->orderBy('no_reff_idt')
            ->limit(20)->get();

        return response()->json($data->map(function ($item) {
            $sifat = $item->nominal > 0 ? 'Kerugian Negara' : 'Administrasi';
            return ['id' => $item->no_reff_idt, 'text' => $item->no_reff_idt . ' - ' . $sifat];
        }));
    }

    public function showListLHP(Request $request)
    {
        $data = Level4::with([
            'rekomendasi_satker' => function ($query) {
                $query->withSum('setoran', 'nilai_tl_idr')
                    ->withSum('setoran', 'nilai_tl_usd')
                    ->withSum('setoran', 'nilai_tl_eu')
                    ->withSum('setoran', 'nilai_tl_krw')
                    ->with([
                        'satker.unor',
                        'rekomendasi.temuan'
                    ]);
            },
            'lhp'
        ])
        ->whereHas('rekomendasi_satker', function ($query) use ($request) {
            $query->forModuleUser(session('user'))
                ->where('no_reff_idt', $request->no_reff_idt);
        })
        ->get();
        return view('grid.gridModule1Continue', compact('data'));
    }

    public function formRiwayatTL($id, $idSatker)
    {   
        $data = Level3::with("rekomendasi.temuan.lhp")->where("id_rekomendasi", $id)->where("id_satker", $idSatker)->first();
        $idLHP = $data->id_lhp;
        $satker = Satker::find($idSatker);
        $history = Level4::where("id_rekom_satker", $data->id)->with("status_siptl")->with("status_unor")->orderBy("no_urut", "desc")->get();
        $idRekomSatker = $data->id;

        /*
        $sqlStmt = "SELECT 
                    IFNULL(sum(nilai_tl_setoran_idr+nilai_tl_dokumen_idr+nilai_tl_perbaikan_idr),0) as nilai_reach_tl_idr, 
                    IFNULL(sum(nilai_tl_setoran_usd+nilai_tl_dokumen_usd+nilai_tl_perbaikan_usd),0) as nilai_reach_tl_usd, 
                    IFNULL(sum(nilai_tl_setoran_eu+nilai_tl_dokumen_eu+nilai_tl_perbaikan_eu),0) as nilai_reach_tl_eu 
                    FROM `ptl_level_4`
                    WHERE `id_rekom_satker`='".$idRekomSatker."'";
        $reach = DB::select(DB::raw($sqlStmt))[0];
        */
        $reach = Level4::getNilaiKerugian($id, $idSatker,  $idRekomSatker); 

        return view('forms.formListTL', compact("data", "idLHP", "satker", "id", "history", "reach", "idSatker"));
    }
}
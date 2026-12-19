<?php

namespace App\Http\Controllers;

use App\Entity\Satker;
use App\Entity\Unor;
use App\Entity\Level4;
use App\Services\QueryIrisanService;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;

class IrisanController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function inquiry()
    {   
        $unor = DB::select(DB::raw("SELECT * FROM `unor`"));
        return view('reports.filterReportIrisan', compact("unor"));
    }

    public function irisanDisplay()
    {   
        return view('reports.irisanDisplay');
    }

    public function getDataIrisan(Request $request)
    {
        $tahun1 = $request->tahun1;
        $tahun2 = $request->tahun2 ?? null;

        $unor = explode(",", $request->unit_organisasi);
        $query1 = QueryIrisanService::createQuery("=1", $unor, $tahun1, $tahun2);
        $query2 = QueryIrisanService::createQuery(">1", $unor, $tahun1, $tahun2);

        $sqlStmt = $query1." UNION ".$query2;

        $data = DB::select(DB::raw($sqlStmt));
        
        return view('reports.irisanLoadData', 
            compact(
                "data",
                "tahun1",
                "tahun2",
                "unor"
            ));
    }

}
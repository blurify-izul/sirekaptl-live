<?php

namespace App\Http\Controllers;

use App\Entity\StaticStatus;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class StaticStatusController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function formUpdateStatus(Request $request)
    {   
        $data = StaticStatus::orderBy("id", "ASC")->get();
        return view('forms.FormStatusStatic', compact("data"));
    }

    public function save(Request $request)
    {   
        self::$notif = "Data berhasil tersimpan";
        self::$type = "success";
        $data = null;
        $id = 0;

        try
        {            
            for($x = 1; $x <= $request->total; $x++)
            {
                $id = "id".$x;
                $jenis = "jenis".$x;
                $jml = "jml".$x;
                $persen = "persen".$x;
                $idr = "idr".$x;
                $usd = "usd".$x;
                $euro = "euro".$x;

                $data = StaticStatus::find($request->$id);
                $data->jenis = $request->$jenis;
                $data->jml = $request->$jml;
                $data->persen = $request->$persen;
                $data->idr = $request->$idr;
                $data->usd = $request->$usd;
                $data->euro = $request->$euro;
                $data->save();
            }            
        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/static-status'));
    }

}
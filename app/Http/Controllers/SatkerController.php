<?php

namespace App\Http\Controllers;
use App\Entity\Satker;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class SatkerController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Satker::where("is_active", 1)->with("unor")->with("lokasi")->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridSatker');
    }
    
    public function browse(Request $request)
    {
        if ($request->ajax()) {
            $data = Satker::where("is_active", 1)->with("unor")->with("lokasi")->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('browse.browseSatker');
    }

    public function form($id = null)
    {
        $edit = null;
        if(!empty($id))
        {
            $edit = Satker::find($id);
        }
        return view('forms.formDirektorat', compact("edit", "lembaga"));
    }

    public function checkExistKode(Request $request){
        $exist = Direktorat::where("kode", $request->kode)->first();
        $output = true;        
        if($exist)
        {
            $output = false;
        }
        echo json_encode($output);
    }

    public function save(Request $request)
    {
        self::$notif = "Data berhasil tersimpan";
        self::$type = "success";
        $data = null;
        $id = 0;

        try
        {            
            $accessType = "add_data";
            if(!empty($request->id))
            {   $id = $request->id;
                $accessType = "edit_data";
            
                $data = Direktorat::find($request->id);
                $data->modified_date = date("Y-m-d H:i:s");
                $data->modified_user = session('user')->name;
            }
            else{
                $data = new Direktorat;
                $data->kode = $request->kode;
                $data->singkatan = $request->singkatan;
                $data->add_date = date("Y-m-d H:i:s");
                $data->add_user = session('user')->name;
            }

            $data->lembaga_id = $request->lembaga_id;
            $data->nama = $request->nama;
            $data->description = $request->description;
            $data->save();

            GlobalVars::writeLog($accessType, "direktorat", "id", $id);

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/direktorat-form'));
    }

    public function delete($id = null)
    {
        self::$notif = "Data berhasil dihapus";
        self::$type = "success";

        try
        {            
            GlobalVars::writeLog("delete_data", "lembaga", "id", $id);
            
            $data = Lembaga::where("id", $id)->first();
            $data->is_active = 0;
            $data->save();
            //$data->delete();
        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal dihapus";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/direktorat'));
    }

}

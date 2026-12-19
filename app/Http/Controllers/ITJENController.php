<?php

namespace App\Http\Controllers;
use App\Entity\ITJEN;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class ITJENController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ITJEN::where("is_active", 1)->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridITJEN');
    }

    public function form($id = null)
    {
        $edit = null;
        if(!empty($id))
        {
            $edit = ITJEN::find($id);
        }
        return view('forms.formITJEN', compact("edit"));
    }

    public function checkExist(Request $request){
        $exist = ITJEN::where("kode", $request->kode)->first();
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
            
                $data = ITJEN::find($request->id);
                $data->modified_date = date("Y-m-d H:i:s");
                $data->modified_user = session('user')->name;
            }
            else{
                $data = new ITJEN;
                $data->kode = $request->kode;
                $data->add_date = date("Y-m-d H:i:s");
                $data->add_user = session('user')->name;
            }

            $data->nama = $request->nama;
            $data->description = $request->description;
            $data->save();

            GlobalVars::writeLog($accessType, "itjen", "id", $id);

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/itjen-form'));
    }

    public function delete($id = null)
    {
        self::$notif = "Data berhasil dihapus";
        self::$type = "success";

        try
        {            
            GlobalVars::writeLog("delete_data", "itjen", "id", $id);
            
            $data = ITJEN::where("id", $id)->first();
            $data->is_active = 0;
            $data->deleted_date = date("Y-m-d H:i:s");
            $data->deleted_user = session('user')->name;
            $data->save();
        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal dihapus";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/itjen'));
    }

}

<?php

namespace App\Http\Controllers;
use App\Entity\Level0;
use App\Entity\Level1;
use App\Entity\JenisLHP;
use App\Entity\TaggingTemuan;
use App\Entity\JenisTemuan;
use App\Entity\Satker;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class DataTemuanController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $sqlStmt = "SELECT  @a:=@a+1 AS serial_number, a.* FROM (
                            SELECT ptl_level_1.*, ptl_level_0.nomor_lhp, ptl_level_0.tahun, ptl_level_0.tagging_temuan, 
                            `jenis_lhp`.`nama` as jenis from `ptl_level_1` 
                            join ptl_level_0 on ptl_level_0.`id`=`ptl_level_1`.`id_lhp` 
                            join `jenis_lhp` on `jenis_lhp`.`id`=`ptl_level_0`.`id_jenis_lhp`
                            ORDER BY `tahun` DESC
                        ) as a JOIN (SELECT @a:= 0) AS b ON 1=1";
            $data = DB::select(DB::raw($sqlStmt));
            
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridTemuan');
    }

    public function form($id = null)
    {
        $edit = null;
        $jenis_temuan = JenisTemuan::all();
        if(!empty($id))
        {
            $sqlStmt = "SELECT ptl_level_1.*, ptl_level_0.nomor_lhp, ptl_level_0.tahun, ptl_level_0.tagging_temuan, 
                `jenis_lhp`.`nama` as jenis from `ptl_level_1` 
                join ptl_level_0 on ptl_level_0.`id`=`ptl_level_1`.`id_lhp` 
                join `jenis_lhp` on `jenis_lhp`.`id`=`ptl_level_0`.`id_jenis_lhp`
                WHERE  `ptl_level_1`.`id`='".$id."'";
            $edit = DB::select(DB::raw($sqlStmt))[0];
            //dd($edit);
        }
        return view('forms.formDataTemuan', compact("edit", "jenis_temuan"));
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
            {   
                $id = $request->id;
                $accessType = "edit_data";
                
                $data = Level1::find($request->id);
                $data->modified_date = date("Y-m-d H:i:s");
                $data->modified_user = session('user')->name;
            }
            else{

                $qMax = "SELECT MAX(no_temuan)+1 as no_temuan from `ptl_level_1`";
                $noTemuan = DB::select(DB::raw($qMax))[0];

                $data = new Level1;
                $data->no_temuan = $noTemuan->no_temuan;
                $data->add_date = date("Y-m-d H:i:s");
                $data->add_user = session('user')->name;
            }

            $data->id_jenis_temuan = $request->jenis_temuan;
            $data->id_lhp = $request->id_lhp;
            $data->temuan = $request->temuan;
            $data->save();

            GlobalVars::writeLog($accessType, "ptl_level_1", "id", $id);

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/data-temuan-form'));
    }

    public function delete($id = null)
    {
        self::$notif = "Data berhasil dihapus";
        self::$type = "success";

        try
        {            
            GlobalVars::writeLog("delete_data", "ptl_level_1", "id", $id);
            
            $data = Level1::where("id", $id)->first();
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
        return redirect(url('/data-temuan'));
    }


}

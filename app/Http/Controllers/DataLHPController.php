<?php

namespace App\Http\Controllers;
use App\Entity\Level0;
use App\Entity\JenisLHP;
use App\Entity\TaggingTemuan;
use App\Entity\JenisTemuan;
use App\Entity\Satker;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Services\LhpCsvImporter;

class DataLHPController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $sqlStmt = "SELECT  @a:=@a+1 AS serial_number, a.* FROM (
                            SELECT  ptl_level_0.*, `jenis_lhp`.`nama` AS jenis FROM ptl_level_0 
                            JOIN `jenis_lhp` ON `jenis_lhp`.`id`=`ptl_level_0`.`id_jenis_lhp`
                            ORDER BY `tahun` DESC
                        ) AS a JOIN (SELECT @a:= 0) AS b ON 1=1";
            $data = DB::select(DB::raw($sqlStmt));
            
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridLHP');
    }

    public function form($id = null)
    {
        $edit = null;
        $jenis_lhp = JenisLHP::all();
        $tagging_temuan = TaggingTemuan::all();
        if(!empty($id))
        {
            $edit = Level0::find($id);
        }
        return view('forms.formDataLHP', compact("edit", "jenis_lhp", "tagging_temuan"));
    }

    public function checkExist(Request $request){
        $query = Level0::where("nomor_lhp", trim($request->nomor_lhp));
        if ($request->filled('id')) $query->where('id', '<>', $request->id);
        $exist = $query->first();
        $output = true;        
        if($exist)
        {
            $output = false;
        }
        echo json_encode($output);
    }

    public function save(Request $request)
    {
        if (!session('user') || session('user')->access_type !== 'full') abort(403);
        $request->merge(['nomor_lhp' => trim((string) $request->nomor_lhp)]);
        $validator = Validator::make($request->all(), [
            'id' => 'nullable|integer|exists:ptl_level_0,id',
            'nomor_lhp' => ['required', 'string', 'max:100', Rule::unique('ptl_level_0', 'nomor_lhp')->ignore($request->id)],
            'tahun' => 'required|digits:4',
            'jenis_lhp' => 'required|integer|exists:jenis_lhp,id',
            'tagging_temuan' => 'nullable|string|max:150',
            'description' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return redirect('/data-lhp-form'.($request->id ? '/'.$request->id : ''))
                ->withErrors($validator)->withInput();
        }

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
            
                $data = Level0::find($request->id);
                $data->modified_date = date("Y-m-d H:i:s");
                $data->modified_user = session('user')->name;
            }
            else{
                $data = new Level0;
                $data->add_date = date("Y-m-d H:i:s");
                $data->add_user = session('user')->name;
            }

            $data->nomor_lhp = $request->nomor_lhp;
            $data->tahun = $request->tahun;
            $data->tagging_temuan = $request->tagging_temuan;
            $data->id_jenis_lhp = $request->jenis_lhp;
            $data->description = $request->description;
            $data->is_active = 1;
            $data->save();

            GlobalVars::writeLog($accessType, "ptl_level_0", "id", $data->id);

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/data-lhp'));
    }

    public function import(Request $request, LhpCsvImporter $importer)
    {
        if (!session('user') || session('user')->access_type !== 'full') abort(403);
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:51200',
        ]);

        try {
            $result = $importer->import($request->file('file_csv')->getRealPath(), session('user')->name);
            session()->flash('notif', ['type' => 'success', 'notification' => 'Impor selesai: '.$result['lhp'].' LHP, '.$result['temuan'].' temuan, '.$result['rekomendasi'].' rekomendasi, '.$result['satker'].' penugasan satker. '.$result['lhp_dilewati'].' LHP lama dilewati.']);
        } catch (\Exception $e) {
            session()->flash('notif', ['type' => 'error', 'notification' => 'Impor dibatalkan: '.$e->getMessage()]);
        }

        return redirect('/data-lhp');
    }

    public function delete($id = null)
    {
        self::$notif = "Data berhasil dihapus";
        self::$type = "success";

        try
        {            
            GlobalVars::writeLog("delete_data", "ptl_level_0", "id", $id);
            
            $data = Level0::where("id", $id)->first();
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
        return redirect(url('/data-lhp'));
    }

    public function browse(Request $request)
    {
        
        if ($request->ajax()) {
            $sqlStmt = "SELECT  @a:=@a+1 AS serial_number, a.* FROM (
                            SELECT  ptl_level_0.*, `jenis_lhp`.`nama` AS jenis FROM ptl_level_0 
                            JOIN `jenis_lhp` ON `jenis_lhp`.`id`=`ptl_level_0`.`id_jenis_lhp`
                            ORDER BY `tahun` DESC
                        ) AS a JOIN (SELECT @a:= 0) AS b ON 1=1";
            $data = DB::select(DB::raw($sqlStmt));

            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('browse.browseLHP');
    }


}

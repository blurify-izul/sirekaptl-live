<?php

namespace App\Http\Controllers;
use App\Entity\Permohonan;
use App\Entity\Approval;
use App\Entity\Validator;
use App\Entity\Verifikator;
use App\Entity\StatusTL;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class ValidatorController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Validator::where("is_active", 1)
                    ->with("permohonan")
                    ->with("permohonan.jenis_lhp")
                    ->with("permohonan.jenis_temuan")
                    ->with("permohonan.satker")
                    ->with("permohonan.satker.unor")
                    ->with("permohonan.satker.lokasi")   
                    ->with("status_tl")                 
                    ->whereIn('workflow_status', [0, 3])
                    ->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridValidator');
    }

    public function form($id)
    {
        $statusTL = StatusTL::all();
        $edit = Validator::with("status_tl")->where("id", $id)->first();
        $permohonan = Permohonan::where("is_active", 1)->where("id", $edit->id_ptl_1)
                ->with("jenis_lhp")
                ->with("jenis_temuan")
                ->with("satker")
                ->with("satker.unor")
                ->with("satker.lokasi")
                ->first();
        
        $approval = Approval::where("is_active", 1)->where("id_ptl_1", $edit->id_ptl_1)
                ->with("status_tl")
                ->first();

        return view('forms.formValidator', compact("edit", "statusTL", "permohonan", "approval"));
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
            $workFlowStatus = $request->workflow_status;
            $data = Validator::find($request->id);
            $data->modified_date = date("Y-m-d H:i:s");
            $data->modified_user = session('user')->name;

            $data->tanggal_validasi = $request->tanggal_validasi." ".date("H:i:s");
            $data->id_status = $request->id_status;

            $data->nilai_memadai_idr = str_replace(",", "", $request->nilai_memadai_idr);
            $data->nilai_memadai_usd = str_replace(",", "", $request->nilai_memadai_usd);
            $data->nilai_memadai_eu = str_replace(",", "", $request->nilai_memadai_eu);
            $data->uraian_verifkasi = $request->uraian_verifkasi;
            $data->catatan_memadai = $request->catatan_memadai;
            $data->workflow_status = $workFlowStatus;            
            $data->save();
            
            GlobalVars::writeLog($accessType, "ptl_3_uki", "id", $data->id);

            if((int) $workFlowStatus > 0)
            {
                self::saveToNext($data->id_ptl_1);
            }

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/validator-form/'.$request->id));
    }

    public function saveToNext($id)
    {
        $data = new Verifikator;
        $data->id_ptl_1 = $id;
        $data->tanggal_submit = date("Y-m-d H:i:s");
        $data->workflow_status = 0;
        $data->add_date = date("Y-m-d H:i:s");
        $data->add_user = session('user')->name;
        $output = $data->save();
        
        return $output;
    }
    
    public function formReturn($id)
    {
        $edit = Validator::with("status_tl")->where("id", $id)->first();
        return view('forms.formReturnValidator', compact("edit"));
    }

    public function saveReturn(Request $request)
    {
        self::$notif = "Data berhasil dikembalikan";
        self::$type = "success";
        $data = null;
        $id = 0;

        try
        {            
            $data = Validator::find($request->id);
            $data->is_active = 0;
            $data->save();

            $reff = Approval::where("id_ptl_1", $data->id_ptl_1)->where("is_active", 1)->first();
            $reff->workflow_status = 3;
            $reff->alasan_return = $request->alasan_return;
            $reff->return_by = session('user')->name;
            $reff->return_date = date("Y-m-d H:i:s");
            $reff->save();
        
        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/validator-return/'.$request->id));
    }

}

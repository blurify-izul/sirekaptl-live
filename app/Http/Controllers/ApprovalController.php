<?php

namespace App\Http\Controllers;
use App\Entity\Permohonan;
use App\Entity\Approval;
use App\Entity\Validator;
use App\Entity\StatusTL;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Approval::where("is_active", 1)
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
        return view('grid.gridApproval');
    }

    public function form($id)
    {
        $statusTL = StatusTL::all();
        $edit = Approval::with("status_tl")->where("id", $id)->first();
        $permohonan = Permohonan::where("is_active", 1)->where("id", $edit->id_ptl_1)
                ->with("jenis_lhp")
                ->with("jenis_temuan")
                ->with("satker")
                ->with("satker.unor")
                ->with("satker.lokasi")
                ->first();
        return view('forms.formApproval', compact("edit", "statusTL", "permohonan"));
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
            $data = Approval::find($request->id);
            $data->modified_date = date("Y-m-d H:i:s");
            $data->modified_user = session('user')->name;

            $data->tanggal_approval = $request->tanggal_approval." ".date("H:i:s");
            $data->id_status = $request->id_status;

            $data->nilai_ss_idr = str_replace(",", "", $request->nilai_ss_idr);
            $data->nilai_ss_usd = str_replace(",", "", $request->nilai_ss_usd);
            $data->nilai_ss_eu = str_replace(",", "", $request->nilai_ss_eu);

            $data->nilai_tptd_idr = str_replace(",", "", $request->nilai_tptd_idr);
            $data->nilai_tptd_usd = str_replace(",", "", $request->nilai_tptd_usd);
            $data->nilai_tptd_eu = str_replace(",", "", $request->nilai_tptd_eu);

            $data->nilai_sisa_idr = str_replace(",", "", $request->nilai_sisa_idr);
            $data->nilai_sisa_usd = str_replace(",", "", $request->nilai_sisa_usd);
            $data->nilai_sisa_eu = str_replace(",", "", $request->nilai_sisa_eu);

            $data->uraian_tl_bpk = $request->uraian_tl_bpk;
            $data->kekurangan_tl_bpk = $request->kekurangan_tl_bpk;
            $data->uraian_kurdok = $request->uraian_kurdok;
            $data->status_upload_siptl = $request->status_upload_siptl;   
            $data->workflow_status = $workFlowStatus;            
            $data->save();
            
            GlobalVars::writeLog($accessType, "ptl_2_unor", "id", $data->id);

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
        return redirect(url('/approval-form/'.$request->id));
    }

    public function saveToNext($id)
    {
        $data = new Validator;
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
        $edit = Approval::with("status_tl")->where("id", $id)->first();
        return view('forms.formReturnApproval', compact("edit"));
    }

    public function saveReturn(Request $request)
    {
        self::$notif = "Data berhasil dikembalikan";
        self::$type = "success";
        $data = null;
        $id = 0;

        try
        {            
            $data = Approval::find($request->id);
            $data->is_active = 0;
            $data->save();

            $reff = Permohonan::find($data->id_ptl_1);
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
        return redirect(url('/approval-return/'.$request->id));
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

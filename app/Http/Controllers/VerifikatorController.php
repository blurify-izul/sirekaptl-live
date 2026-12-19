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

class VerifikatorController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Verifikator::where("is_active", 1)
                    ->with("permohonan")
                    ->with("permohonan.jenis_lhp")
                    ->with("permohonan.jenis_temuan")
                    ->with("permohonan.satker")
                    ->with("permohonan.satker.unor")
                    ->with("permohonan.satker.lokasi") 
                    ->with("status_tl")                 
                    ->where("workflow_status", "0")
                    ->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridVerifikator');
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
        
        $validator = Validator::where("is_active", 1)->where("id_ptl_1", $edit->id_ptl_1)
                ->with("status_tl")
                ->first();

        return view('forms.formVerifikasi', compact("edit", "statusTL", "permohonan", "approval", "validator"));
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
            $data = Verifikator::find($request->id);
            $data->modified_date = date("Y-m-d H:i:s");
            $data->modified_user = session('user')->name;

            $data->tanggal_verifikasi = $request->tanggal_verifikasi." ".date("H:i:s");
            $data->id_status = $request->id_status;
            $data->tl_baru_itjen = $request->tl_baru_itjen;
            $data->tl_baru_validasi_uki = $request->tl_baru_validasi_uki;

            $data->nilai_baru_itjen_idr = str_replace(",", "", $request->nilai_baru_itjen_idr);
            $data->nilai_baru_itjen_usd = str_replace(",", "", $request->nilai_baru_itjen_usd);
            $data->nilai_baru_itjen_eu = str_replace(",", "", $request->nilai_baru_itjen_eu);

            $data->nilai_tl_baru_validasi_uki_idr = str_replace(",", "", $request->nilai_tl_baru_validasi_uki_idr);
            $data->nilai_tl_baru_validasi_uki_usd = str_replace(",", "", $request->nilai_tl_baru_validasi_uki_usd);
            $data->nilai_tl_baru_validasi_uki_eu = str_replace(",", "", $request->nilai_tl_baru_validasi_uki_eu);

            $data->nilai_total_tl_idr = str_replace(",", "", $request->nilai_total_tl_idr);
            $data->nilai_total_tl_usd = str_replace(",", "", $request->nilai_total_tl_usd);
            $data->nilai_total_tl_eu = str_replace(",", "", $request->nilai_total_tl_eu);

            $data->sifat_rekomendasi = $request->sifat_rekomendasi;
            $data->tagging_temuan = $request->tagging_temuan;
            $data->rencana_aksi = $request->rencana_aksi;
            $data->status_posisi_dokumen = $request->status_posisi_dokumen;
            $data->workflow_status = $workFlowStatus;            
            $data->save();
            
            GlobalVars::writeLog($accessType, "ptl_4_itjen", "id", $data->id);

            /*
            if((int) $workFlowStatus > 0)
            {
                self::saveToNext($data->id_ptl_1);
            }
            */

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/verifikator-form/'.$request->id));
    }

    public function formReturn($id)
    {
        $edit = Verifikator::with("status_tl")->where("id", $id)->first();
        return view('forms.formReturnVerifikator', compact("edit"));
    }

    public function saveReturn(Request $request)
    {
        self::$notif = "Data berhasil dikembalikan";
        self::$type = "success";
        $data = null;
        $id = 0;

        try
        {            
            $data = Verifikator::find($request->id);
            $data->is_active = 0;
            $data->save();

            $reff = Validator::where("id_ptl_1", $data->id_ptl_1)->where("is_active", 1)->first();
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
        return redirect(url('/verifikator-return/'.$request->id));
    }

}

<?php

namespace App\Http\Controllers;
use App\Entity\Level0;
use App\Entity\Level1;
use App\Entity\Level2;
use App\Entity\Level3;
use App\Entity\Level4;
use App\Entity\Satker;
use App\Entity\StatusTL;
use App\Entity\SetoranTindakLanjut;
use App\Entity\Bank;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class KonfirmasiSIPTLController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;    

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Level4::with("rekomendasi_satker.satker")
            ->with("rekomendasi_satker.satker.unor")
            ->with("lhp")
            ->with("rekomendasi_satker")
            ->with("rekomendasi_satker.rekomendasi")
            ->with("rekomendasi_satker.rekomendasi.temuan")
            ->where("workflow_status", 5)
            ->where("is_last", 1)->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridKonfirmasiSIPTL');
    }


    public function formUpdateSIPTL($id)
    {   
        $edit = Level4::where("id", $id)->first(); 
        $data = Level3::with("rekomendasi")->with("rekomendasi.temuan.lhp")->where("id", $edit->id_rekom_satker)->first();
        $statusSIPTL = StatusTL::where("id", ">", 0)->get();
        $satker = Satker::find($data->id_satker);
        $idLHP = $edit->id_lhp;
        $idRekomSatker = $data->id;
        $reach = Level4::getNilaiKerugian($data->id_rekomendasi, $data->id_satker,  $idRekomSatker);        
        $bank = Bank::where('is_active', 1)->orderBy('nama')->get();     

        $disabled = "disabled";
        
        return view('forms.formKonfirmasiSIPTL', compact("id", "idLHP", "satker", "edit", "disabled", "data", "statusSIPTL", "reach", "bank"));
    }

    public function save(Request $request)
    {   
        self::$notif = "Proses Update/Edit Status SIPTL berhasil tersimpan";
        self::$type = "success";
        $data = null;
        
        try
        {            
            if((int)$request->id_status_siptl === 1)
            {
                $workFlowStatus = 7;
            }
            elseif((int)$request->id_status_siptl === 2)
            {
                $workFlowStatus = 8;
            }
            elseif((int)$request->id_status_siptl === 3)
            {
                $workFlowStatus = 10;
            }
            else{
                $workFlowStatus = 9;
            }
            
            $data = Level4::find($request->id);
            $data->tanggal_update_siptl = $request->tanggal_update_siptl;
            $data->id_status_siptl = $request->id_status_siptl;
            $data->id_status_unor = $request->id_status_unor;
            $data->workflow_status = $workFlowStatus;
            $data->uraian_kurdok = $request->uraian_kurdok;
            $data->finalisasi_rencana_aksi = $request->finalisasi_rencana_aksi;
            
            if(!empty($request->nilai_tl_siptl_idr))
            {
                $data->nilai_tl_siptl_idr = str_replace(",", "", $request->nilai_tl_siptl_idr);                
                if((int)$request->id_status_siptl === 1)
                {
                    $data->nilai_bs_idr = str_replace(",", "", $request->nilai_tl_siptl_idr);
                }
                elseif((int)$request->id_status_siptl === 2)
                {
                    $data->nilai_bt_idr = str_replace(",", "", $request->nilai_tl_siptl_idr);
                }
                elseif((int)$request->id_status_siptl === 3)
                {
                    $data->nilai_ss_idr = str_replace(",", "", $request->nilai_tl_siptl_idr);
                }
                else{
                    $data->nilai_tptd_idr = str_replace(",", "", $request->nilai_tl_siptl_idr);
                }

            }
            
            if(!empty($request->nilai_tl_siptl_usd))
            {
                $data->nilai_tl_siptl_usd = str_replace(",", "", $request->nilai_tl_siptl_usd);
                if((int)$request->id_status_siptl === 1)
                {
                    $data->nilai_bs_usd = str_replace(",", "", $request->nilai_tl_siptl_usd);
                }
                elseif((int)$request->id_status_siptl === 2)
                {
                    $data->nilai_bt_usd = str_replace(",", "", $request->nilai_tl_siptl_usd);
                }
                elseif((int)$request->id_status_siptl === 3)
                {
                    $data->nilai_ss_usd = str_replace(",", "", $request->nilai_tl_siptl_usd);
                }
                else{
                    $data->nilai_tptd_usd = str_replace(",", "", $request->nilai_tl_siptl_usd);
                }
            }
            
            if(!empty($request->nilai_tl_siptl_eu))
            {
                $data->nilai_tl_siptl_eu = str_replace(",", "", $request->nilai_tl_siptl_eu);
                if((int)$request->id_status_siptl === 1)
                {
                    $data->nilai_bs_eu = str_replace(",", "", $request->nilai_tl_siptl_eu);
                }
                elseif((int)$request->id_status_siptl === 2)
                {
                    $data->nilai_bt_eu = str_replace(",", "", $request->nilai_tl_siptl_eu);
                }
                elseif((int)$request->id_status_siptl === 3)
                {
                    $data->nilai_ss_eu = str_replace(",", "", $request->nilai_tl_siptl_eu);
                }
                else{
                    $data->nilai_tptd_eu = str_replace(",", "", $request->nilai_tl_siptl_eu);
                }
            }            

            if((int) $request->id_status_siptl !== 3)
            {
                $data->catatan_siptl = $request->catatan_siptl;
            }
            else{
                $data->catatan_siptl = "";
            }

            if((int) $request->id_status_unor !== 3)
            {
                $data->catatan_unor = $request->catatan_unor;
            }
            else{
                $data->catatan_unor = "";
            }

            $data->user_siptl = session('user')->user_siptl;
            $data->save();

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('update-siptl-form/'.$request->id));
    }

    
}
<?php

namespace App\Http\Controllers;
use App\Entity\Level0;
use App\Entity\Level1;
use App\Entity\Level2;
use App\Entity\Level3;
use App\Entity\Level4;
use App\Entity\Level4SIPTL;
use App\Entity\Satker;
use App\Entity\StatusTL;
use App\Entity\SetoranTindakLanjut;
use App\Entity\Bank;
use App\Entity\PTLDump;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class StatusSIPTLController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $sqlStmt = "SELECT  @a:=@a+1 AS serial_number, a.* FROM (
                SELECT 
                `ptl_level_0`.`nomor_lhp`, `ptl_level_0`.`description`, `ptl_level_1`.`temuan`,
                `ptl_level_2`.`id` AS id_rekomendasi, `ptl_level_2`.`no_reff_lhp`, `ptl_level_2`.`no_reff_idt`, `ptl_level_2`.`rekomendasi`, 
                `ptl_level_2`.`rekomendasi_nilai_idr`, `ptl_level_2`.`rekomendasi_nilai_usd`, `ptl_level_2`.`rekomendasi_nilai_euro`,
                IFNULL(SUM(`ptl_level_4`.`nilai_unor_idr`), 0) AS nilai_unor_idr, 
                IFNULL(SUM(`ptl_level_4`.`nilai_unor_usd`), 0) AS nilai_unor_usd, 
                IFNULL(SUM(`ptl_level_4`.`nilai_unor_eu`), 0) AS nilai_unor_eu,
                IFNULL(SUM(`ptl_level_4`.`nilai_tl_siptl_idr`), 0) AS nilai_siptl_idr, 
                IFNULL(SUM(`ptl_level_4`.`nilai_tl_siptl_usd`), 0) AS nilai_siptl_usd, 
                IFNULL(SUM(`ptl_level_4`.`nilai_tl_siptl_eu`), 0) AS nilai_siptl_eu
                FROM `ptl_level_0`
                JOIN `ptl_level_1` ON `ptl_level_1`.`id_lhp`=`ptl_level_0`.`id`
                JOIN `ptl_level_2` ON `ptl_level_2`.`id_temuan`=`ptl_level_1`.`id`
                JOIN `ptl_level_3` ON `ptl_level_3`.`id_rekomendasi`=`ptl_level_2`.`id`
                JOIN `ptl_level_4` ON `ptl_level_4`.`id_rekom_satker`=`ptl_level_3`.`id`
                WHERE `ptl_level_3`.`id_satker` is not null AND `ptl_level_4`.`workflow_status`<=11
                GROUP BY `ptl_level_0`.`id`, `ptl_level_1`.`id`, `ptl_level_2`.`id`
                ORDER BY `ptl_level_0`.`tahun` DESC
                ) as a JOIN (SELECT @a:= 0) AS b ON 1=1
            ";
            $data = DB::select(DB::raw($sqlStmt));

            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridProsesSIPTL');
    }

    public function updated(Request $request)
    {
        if ($request->ajax()) {
            $sqlStmt = "SELECT  @a:=@a+1 AS serial_number, a.* FROM (
                    SELECT 
                    `ptl_level_4`.*, `ptl_level_3`.`no_reff_idt`,
                    `ptl_level_0`.`nomor_lhp`, `ptl_level_0`.`description` as desc_asal, `ptl_level_1`.`temuan`,
                    `ptl_level_2`.`id` AS id_rekomendasi, `ptl_level_2`.`no_reff_lhp`, `ptl_level_2`.`rekomendasi`, 
                    `ptl_level_2`.`rekomendasi_nilai_idr`, `ptl_level_2`.`rekomendasi_nilai_usd`, `ptl_level_2`.`rekomendasi_nilai_euro`, 
                    `satker`.`nama` as nama_satker, `satker`.`kode` as kode_satker, `unor`.`nama` as nama_unor,  `status_unor`.`kode` AS kode_status_unor, 
                    `status_siptl`.`kode` AS kode_status_siptl
                    FROM `ptl_level_4`
                    JOIN `ptl_level_3` ON `ptl_level_3`.id=`ptl_level_4`.`id_rekom_satker`
                    JOIN `ptl_level_2` ON `ptl_level_2`.`id`=`ptl_level_3`.`id_rekomendasi`
                    JOIN `ptl_level_1` ON `ptl_level_1`.`id`=`ptl_level_2`.`id_temuan`
                    JOIN `ptl_level_0` ON `ptl_level_0`.`id`=`ptl_level_1`.`id_lhp`
                    JOIN `satker` ON `satker`.`id`=`ptl_level_3`.`id_satker`
                    JOIN `unor` ON `unor`.`id`=`satker`.`id_unor`
                    JOIN `status_tl` AS status_siptl ON `status_siptl`.`id`=`ptl_level_4`.`id_status_siptl`
                    JOIN `status_tl` AS status_unor ON `status_unor`.`id`=`ptl_level_4`.`id_status_unor`
                    WHERE `ptl_level_4`.`workflow_status`>11 AND `ptl_level_3`.`id_satker` IS NOT NULL
                    ORDER BY `ptl_level_0`.`tahun` DESC
                ) as a JOIN (SELECT @a:= 0) AS b ON 1=1";

            $data = DB::select(DB::raw($sqlStmt));
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridEditSIPTL');
    }

    /*
    public function updated(Request $request)
    {
        if ($request->ajax()) {
            $data = Level4::with("rekomendasi_satker.satker")
            ->with("rekomendasi_satker.satker.unor")
            ->with("lhp")
            ->with("rekomendasi_satker")
            ->with("rekomendasi_satker.rekomendasi")
            ->with("rekomendasi_satker.rekomendasi.temuan")
            ->with("status_siptl")
            ->with("status_unor")
            ->where("workflow_status", ">", 11)
            ->whereRelation('rekomendasi_satker', 'id_satker', '!=', '')
            ->where("is_last", 1)->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridEditSIPTL');
    }
    */

    public function updatedTest(Request $request)
    {
        $data = Level4::with("rekomendasi_satker.satker")
        ->with("rekomendasi_satker.satker.unor")
        ->with("lhp")
        ->with("rekomendasi_satker")
        ->with("rekomendasi_satker.rekomendasi")
        ->with("rekomendasi_satker.rekomendasi.temuan")
        ->with("status_siptl")
        ->with("status_unor")
        ->where("workflow_status", ">", 11)
        ->whereRelation('rekomendasi_satker', 'id_satker', '!=', '')
        ->where("is_last", 1)->first();
    }


    public function loadUpdateStatusSIPTL($id, $idSatker)
    {
        $data = Level3::with("rekomendasi")->with("rekomendasi.temuan.lhp")->with("satker")->where("id_rekomendasi", $id)->where("id_satker", $idSatker)->first();
        //dd($data);
        $idLHP = $data->id_lhp;
        $idRekomSatker = $data->id;

        $reach = Level4::getNilaiKerugian($id, $idSatker,  $idRekomSatker); 
        $statusSIPTL = StatusTL::where("id", ">", 0)->get();      
        
        return view('forms.formUpdateSIPTLSirekap', compact("data", "id", "reach", "statusSIPTL"));
    }


    public function save(Request $request)
    {   
        self::$notif = "Proses Update/Edit Status SIPTL berhasil tersimpan";
        self::$type = "success";
        $data = null;
        
        try
        {            
            
            $request->attributes->set('audit_ref', Level3::whereKey($request->id_rekom_satker)->value('no_reff_idt'));
            $data = Level4SIPTL::where("id_rekom_satker", $request->id_rekom_satker)->first();
            $dataLHP = Level0::where("id", $request->id_lhp)->first();
            $nomorLHP = $dataLHP->nomor_lhp;
            
            if(empty($data))
            {
                $data = new Level4SIPTL;
            }
            $data->tanggal_update_siptl = $request->tanggal_update_siptl;
            $data->id_status_siptl = $request->id_status_siptl;
            //$data->workflow_status = $workFlowStatus;
            $data->id_lhp = $request->id_lhp;
            $data->id_rekom_satker = $request->id_rekom_satker;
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

            $data->user_siptl = session('user')->user_siptl;
            $data->save();

            if($request->id_status_siptl > 2)
            {
                
                $statusTL = StatusTL::where("id", $request->id_status_siptl)->first();
                PTLDump::where("no_reff_idt", $request->no_reff_idt)->update(["status_siptl" => $statusTL->kode, "status_unor" => $statusTL->kode]);
                
                /*
                if($statusTL->kode === "SS")
                {
                    //dd("sini");
                    Level4::where("id_lhp", $request->id_lhp)->update(["workflow_status" => 14, "id_status_unor" => $request->id_status_siptl, "id_status_siptl" => $request->id_status_siptl]);

                    //dd($request->id_lhp);
                }
                else{
                    Level4::where("id_lhp", $request->id_lhp)->update(["workflow_status" => 15, "id_status_unor" => $request->id_status_siptl, "id_status_siptl" => $request->id_status_siptl]);
                }
                */
            }            

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('update-siptl-form/'.$request->id_rekom_satker.'/'.$request->id_satker));
    }

    
}
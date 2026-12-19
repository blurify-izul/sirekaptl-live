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

class StatusUNORController extends Controller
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
        return view('grid.gridStatusUNOR');
    }


    public function formUpdateUNOR($id)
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
        
        return view('forms.formStatusUNOR', compact("id", "idLHP", "satker", "edit", "disabled", "data", "statusSIPTL", "reach", "bank"));
    }

    public function save(Request $request)
    {   
        self::$notif = "Proses Update/Edit Status UNOR berhasil tersimpan";
        self::$type = "success";
        $data = null;
        
        try
        {            
            if((int)$request->id_status_unor === 1)
            {
                $workFlowStatus = 7;
            }
            elseif((int)$request->id_status_unor === 2)
            {
                $workFlowStatus = 8;
            }
            elseif((int)$request->id_status_unor === 3)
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
            
            if((int) $request->id_status_unor !== 3)
            {
                $data->catatan_unor = $request->catatan_unor;
            }
            else{
                $data->catatan_unor = "";
            }

            if((int) $request->id_status_unor !== 3)
            {
                $data->catatan_unor = $request->catatan_unor;
            }
            else{
                $data->catatan_unor = "";
            }

            $data->user_update_unor = session('user')->name;
            $data->save();

            self::saveDetail($request, $data->id);

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('update-unor-form/'.$request->id));
    }

    public function saveDetail($request, $id)
    {
        
        // Penyimpanan Bukti Setor
        if($request->setoran_bank === "ya")
        {
            $total_nilai_tl_idr = 0;
            $total_nilai_tl_usd = 0;
            $total_nilai_tl_eu = 0;

            //SetoranTindakLanjut::where("id_ptl", $id)->delete();
            $totalItemSetoran = $request->jumlahRowSetoran;
            for($x = 1; $x <= (int) $totalItemSetoran; $x++)
            {
                
                $ntpn = "ntpn_setoran".$x;
                $tl_idr = "nilai_tl_setoran_idr".$x;
                $tl_usd = "nilai_tl_setoran_usd".$x;
                $tl_eu = "nilai_tl_setoran_eu".$x;
                $id_bank = "id_bank_setoran".$x;
                $file = "file_setoran".$x;
                $catatan = "catatan_setoran".$x;
                $item_id = "setoran_id".$x;
            
                if(!empty($request->$ntpn) && !empty($request->$tl_idr))
                {
                    $total_nilai_tl_idr =  $total_nilai_tl_idr + (float) str_replace(",", "", $request->$tl_idr);
                    $total_nilai_tl_usd = $total_nilai_tl_usd + (float) str_replace(",", "", $request->$tl_usd);
                    $total_nilai_tl_eu = $total_nilai_tl_eu+ (float) str_replace(",", "", $request->$tl_eu);

                    if((int) $request->$item_id > 0)
                    {
                        $data = SetoranTindakLanjut::where("id", $request->$item_id)->first();
                    }
                    else{
                        $data = new SetoranTindakLanjut;
                    }

                    $data->id_ptl = $id;
                    $data->jenis = "setoran";
                    $data->ntpn = $request->$ntpn;
                    $data->nilai_unor_idr = (float) str_replace(",", "", $request->$tl_idr);
                    $data->nilai_unor_usd = (float) str_replace(",", "", $request->$tl_usd);
                    $data->nilai_unor_eu = (float) str_replace(",", "", $request->$tl_eu);
                    $data->id_bank = $request->$id_bank;
                    $data->description = $request->$catatan;

                    
                    
                    if(!empty($request->file($file)))
                    {
                        $evidence_file = $request->file($file);
                        $evidence_file_name = date("His")."_buktiSetorNTPN_".str_replace(' ', '',$request->$ntpn).'_'.str_replace(' ', '', $evidence_file->getClientOriginalName());
                        $evidence_file->move('public/assets/upload_file/', $evidence_file_name);                
                        $data->evidence_file = $evidence_file_name;
                    }

                    $data->add_date = date("Y-m-d H:i:s");
                    $data->add_user = session('user')->name;
                    $data->save();
                }
            }
            

            $totalItemDokumen = $request->jumlahRowDokumen;
            
            
            for($x = 1; $x <= (int) $totalItemDokumen; $x++)
            {   
                $ntpn = "ntpn_dokumen".$x;
                $tl_idr = "nilai_tl_dokumen_idr".$x;
                $tl_usd = "nilai_tl_dokumen_usd".$x;
                $tl_eu = "nilai_tl_dokumen_eu".$x;
                $file = "file_dokumen".$x;
                $catatan = "catatan_dokumen".$x;
                $item_id = "dokumen_id".$x;
            
                if(!empty($request->$tl_idr))
                {
                    $total_nilai_tl_idr =  $total_nilai_tl_idr + (float) str_replace(",", "", $request->$tl_idr);
                    $total_nilai_tl_usd = $total_nilai_tl_usd + (float) str_replace(",", "", $request->$tl_usd);
                    $total_nilai_tl_eu = $total_nilai_tl_eu+ (float) str_replace(",", "", $request->$tl_eu);

                    if((int) $request->$item_id > 0)
                    {
                        $data = SetoranTindakLanjut::where("id", $request->$item_id)->first();
                    }
                    else{
                        $data = new SetoranTindakLanjut;
                    }
                    
                    $data->id_ptl = $id;
                    $data->jenis = "dokumen";
                    $data->ntpn = "0";
                    $data->nilai_unor_idr = (float) str_replace(",", "", $request->$tl_idr);
                    $data->nilai_unor_usd = (float) str_replace(",", "", $request->$tl_usd);
                    $data->nilai_unor_eu = (float) str_replace(",", "", $request->$tl_eu);
                    $data->description = $request->$catatan;
                    
                    if(!empty($request->file($file)))
                    {
                        $evidence_file = $request->file($file);
                        $evidence_file_name = date("His")."_pertanggungjawabanNTPN_".str_replace(' ', '',$request->$ntpn).'_'.str_replace(' ', '', $evidence_file->getClientOriginalName());
                        $evidence_file->move('public/assets/upload_file/', $evidence_file_name);                
                        $data->evidence_file = $evidence_file_name;
                    }

                    $data->add_date = date("Y-m-d H:i:s");
                    $data->add_user = session('user')->name;
                    $data->save();
                }
            }

            $totalItemPerbaikan = $request->jumlahRowPerbaikan;
            for($x = 1; $x <= (int) $totalItemPerbaikan; $x++)
            {
                
                $ntpn = "ntpn_perbaikan".$x;
                $tl_idr = "nilai_tl_perbaikan_idr".$x;
                $tl_usd = "nilai_tl_perbaikan_usd".$x;
                $tl_eu = "nilai_tl_perbaikan_eu".$x;
                $file = "file_perbaikan".$x;
                $catatan = "catatan_perbaikan".$x;
                $item_id = "perbaikan_id".$x;
            
                if(!empty($request->$tl_idr))
                {
                    $total_nilai_tl_idr =  $total_nilai_tl_idr + (float) str_replace(",", "", $request->$tl_idr);
                    $total_nilai_tl_usd = $total_nilai_tl_usd + (float) str_replace(",", "", $request->$tl_usd);
                    $total_nilai_tl_eu = $total_nilai_tl_eu+ (float) str_replace(",", "", $request->$tl_eu);

                    if((int) $request->$item_id > 0)
                    {
                        $data = SetoranTindakLanjut::where("id", $request->$item_id)->first();
                    }
                    else{
                        $data = new SetoranTindakLanjut;
                    }

                    $data->id_ptl = $id;
                    $data->jenis = "perbaikan";
                    $data->ntpn = "0";
                    $data->nilai_unor_idr = (float) str_replace(",", "", $request->$tl_idr);
                    $data->nilai_unor_usd = (float) str_replace(",", "", $request->$tl_usd);
                    $data->nilai_unor_eu = (float) str_replace(",", "", $request->$tl_eu);
                    $data->description = $request->$catatan;
                    
                    if(!empty($request->file($file)))
                    {
                        $evidence_file = $request->file($file);
                        $evidence_file_name = date("His")."_perbaikanNTPN_".str_replace(' ', '',$request->$ntpn).'_'.str_replace(' ', '', $evidence_file->getClientOriginalName());
                        $evidence_file->move('public/assets/upload_file/', $evidence_file_name);                
                        $data->evidence_file = $evidence_file_name;
                    }

                    $data->add_date = date("Y-m-d H:i:s");
                    $data->add_user = session('user')->name;
                    $data->save();
                }
            }

            //dd($total_nilai_tl_idr);

            $data = Level4::find($id);
            $data->nilai_unor_idr = $total_nilai_tl_idr;
            $data->nilai_unor_usd = $total_nilai_tl_usd;                            
            $data->nilai_unor_eu = $total_nilai_tl_eu;
            $data->save();

        }
    }

    
}
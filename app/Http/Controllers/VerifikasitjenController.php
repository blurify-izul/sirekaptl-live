<?php

namespace App\Http\Controllers;
use App\Entity\Level0;
use App\Entity\Level1;
use App\Entity\Level2;
use App\Entity\Level3;
use App\Entity\Level4;
use App\Entity\Satker;
use App\Entity\PICTindakLanjut;
use App\Entity\SetoranTindakLanjut;
use App\Entity\Bank;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class VerifikasitjenController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        //dd(session('unor_in'));
        if ($request->ajax()) {
            if((int) session('user')->user_level === 4)
            {
                $data = Level4::with("rekomendasi_satker.satker")
                ->with("rekomendasi_satker.satker.unor")
                ->with("rekomendasi_satker.satker.unor.itjen")
                ->with("lhp")
                ->with("rekomendasi_satker")
                ->with("rekomendasi_satker.rekomendasi")
                ->with("rekomendasi_satker.rekomendasi.temuan")
                ->where("workflow_status", 4)
                ->whereRelation("rekomendasi_satker.satker.unor", fn($q) => $q->whereIn('id', session('unor_in')))->get();
            }
            else{
                $data = Level4::with("rekomendasi_satker.satker")
                ->with("rekomendasi_satker.satker.unor")
                ->with("rekomendasi_satker.satker.unor.itjen")
                ->with("lhp")
                ->with("rekomendasi_satker")
                ->with("rekomendasi_satker.rekomendasi")
                ->with("rekomendasi_satker.rekomendasi.temuan")
                ->where("workflow_status", 4)->get();
            }
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridVerifikasiItjen');
    }

    public function printVerifikasi(Request $request)
    {
        //dd(session('unor_in'));
        if ($request->ajax()) {
            if((int) session('user')->user_level === 5)
            {
                $data = Level4::with("rekomendasi_satker.satker")
                ->with("rekomendasi_satker.satker.unor")
                ->with("rekomendasi_satker.satker.unor.itjen")
                ->with("lhp")
                ->with("rekomendasi_satker")
                ->with("rekomendasi_satker.rekomendasi")
                ->with("rekomendasi_satker.rekomendasi.temuan")
                ->where("workflow_status", 5)
                ->whereRelation("rekomendasi_satker.satker.unor", fn($q) => $q->whereIn('id', session('unor_in')))->get();
            }
            else{
                $data = Level4::with("rekomendasi_satker.satker")
                ->with("rekomendasi_satker.satker.unor")
                ->with("rekomendasi_satker.satker.unor.itjen")
                ->with("lhp")
                ->with("rekomendasi_satker")
                ->with("rekomendasi_satker.rekomendasi")
                ->with("rekomendasi_satker.rekomendasi.temuan")
                ->where("workflow_status", 4)->get();
            }
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.printVerifikasiITJEN');
    }

    public function formValidasiTL($id)
    {   
        $edit = Level4::where("id", $id)->first(); 
        $data = Level3::with("rekomendasi")->with("rekomendasi.temuan.lhp")->where("id", $edit->id_rekom_satker)->first();
        $satker = Satker::find($data->id_satker);
        $idLHP = $edit->id_lhp;
        $idRekomSatker = $data->id;
        $bank = Bank::where('is_active', 1)->orderBy('nama')->get();    
        $reach = Level4::getNilaiKerugian($data->id_rekomendasi, $data->id_satker,  $idRekomSatker); 
        $disabled = "disabled";
        
        return view('forms.formVerifikasiITJEN', compact("id", "idLHP", "satker", "edit", "disabled", "data", "reach", "bank"));
    }

    public function save(Request $request)
    {   
        self::$notif = "Proses Verifikasi ITJEN berhasil tersimpan";
        self::$type = "success";
        $data = null;
        
        try
        {            
            if($request->status_itjen === "MEMADAI")
            {
                $workFlowStatus = 5;
            }
            else{
                $workFlowStatus = 6;
            }
            
            $data = Level4::find($request->id);
            $data->tanggal_verifikasi_itjen = $request->tanggal_verifikasi_itjen;
            $data->status_itjen = $request->status_itjen;
            $data->workflow_status = $workFlowStatus;            

            if($request->status_itjen === "belum_memadai")
            {
                $data->catatan_itjen = $request->catatan_itjen;
            }
            $data->user_itjen = session('user')->name;
            $data->save();

            if($request->is_setoran === "ya")
            {
                self::saveDetail($request, $request->id);
            }

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('proses-verifikasi-itjen-form/'.$request->id));
    }

    public function saveDetail($request, $id)
    {
        // Penyimpanan Bukti Setor
        $total_nilai_tl_idr = 0;
        $total_nilai_tl_usd = 0;
        $total_nilai_tl_eu = 0;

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

                $data = SetoranTindakLanjut::where("id", $request->$item_id)->first();
                $data->id_ptl = $id;
                $data->jenis = "setoran";
                $data->ntpn = $request->$ntpn;
                $data->nilai_itjen_idr = (float) str_replace(",", "", $request->$tl_idr);
                $data->nilai_itjen_usd = (float) str_replace(",", "", $request->$tl_usd);
                $data->nilai_itjen_eu = (float) str_replace(",", "", $request->$tl_eu);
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
                $total_nilai_tl_idr = $total_nilai_tl_idr + (float) str_replace(",", "", $request->$tl_idr);
                $total_nilai_tl_usd = $total_nilai_tl_usd + (float) str_replace(",", "", $request->$tl_usd);
                $total_nilai_tl_eu = $total_nilai_tl_eu+ (float) str_replace(",", "", $request->$tl_eu);

                $data = SetoranTindakLanjut::where("id", $request->$item_id)->first();                    
                $data->id_ptl = $id;
                $data->jenis = "dokumen";
                $data->ntpn = "0";
                $data->nilai_itjen_idr = (float) str_replace(",", "", $request->$tl_idr);
                $data->nilai_itjen_usd = (float) str_replace(",", "", $request->$tl_usd);
                $data->nilai_itjen_eu = (float) str_replace(",", "", $request->$tl_eu);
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

                $data = SetoranTindakLanjut::where("id", $request->$item_id)->first();
                $data->id_ptl = $id;
                $data->jenis = "perbaikan";
                $data->ntpn = "0";
                $data->nilai_itjen_idr = (float) str_replace(",", "", $request->$tl_idr);
                $data->nilai_itjen_usd = (float) str_replace(",", "", $request->$tl_usd);
                $data->nilai_itjen_eu = (float) str_replace(",", "", $request->$tl_eu);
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

        $data = Level4::find($id);
        $data->nilai_itjen_idr = $total_nilai_tl_idr;
        $data->nilai_itjen_usd = $total_nilai_tl_usd;                            
        $data->nilai_itjen_eu = $total_nilai_tl_eu;
        $data->save();
    }

    
}
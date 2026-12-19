<?php

namespace App\Http\Controllers;

use App\Entity\Jabatan;
use App\Entity\Level0;
use App\Entity\Level1;
use App\Entity\Level2;
use App\Entity\Level3;
use App\Entity\Level4;
use App\Entity\Satker;
use App\Entity\PICTindakLanjut;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class FungsiUnorController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function validasiUKI(Request $request)
    {
        
        if ($request->ajax()) {
            if((int) session('user')->user_level === 2)
            {
                $data = Level4::with("rekomendasi_satker.satker")
                ->with("rekomendasi_satker.satker.unor")
                ->with("lhp")
                ->with("rekomendasi_satker")
                ->with("rekomendasi_satker.rekomendasi")
                ->with("rekomendasi_satker.rekomendasi.temuan")
                ->where("workflow_status", 0)
                ->whereRelation("rekomendasi_satker.satker.unor", "id_unor", "=", session('user')->id_unor)
                ->where("is_last", 1)->get();
            }
            else{
                $data = Level4::with("rekomendasi_satker.satker")
                ->with("rekomendasi_satker.satker.unor")
                ->with("lhp")
                ->with("rekomendasi_satker")
                ->with("rekomendasi_satker.rekomendasi")
                ->with("rekomendasi_satker.rekomendasi.temuan")
                ->where("workflow_status", 0)
                ->where("is_last", 1)->get();
            }
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridPermohonanValidasiUKI');
    }
    
    public function permohonanUKI($id)
    {   
        $edit = Level4::where("id", $id)->first(); 
        return view('forms.formPermohonanUKI', compact("edit"));
    }

    public function permohonanUKISave(Request $request)
    {   
        self::$notif = "Permohonan Validasi UKI Berhasil disimpan";
        self::$type = "success";
        $data = null;
        
        try
        {
            $data = Level4::find($request->id);
            $data->no_surat_permohonan_uki = $request->no_surat_permohonan_uki;
            $data->uraian_permohonan_uki = $request->uraian_permohonan_uki;
            $data->tanggal_permohonan_uki = $request->tanggal_permohonan_uki;
            $data->workflow_status = 1;
            $data->user_permohonan_uki = session('user')->name;
            
            if(!empty($request->file('file_permohonan')))
            {
                $file_permohonan = $request->file('file_permohonan');
                $file_permohonan_name = 'PermohonanValidasiUKI_'.date("His").'_'.str_replace(' ', '', $file_permohonan->getClientOriginalName());
                $file_permohonan->move('public/assets/upload_file/', $file_permohonan_name);                
                $data->file_permohonan_uki = $file_permohonan_name;
            }

            $data->save();
        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('permohonan-uki-form/'.$request->id));
    }

    public function verifikasiITJEN(Request $request)
    {
        if ($request->ajax()) {
            if((int) session('user')->user_level === 2)
            {
                $data = Level4::with("rekomendasi_satker.satker")
                ->with("rekomendasi_satker.satker.unor")
                ->with("lhp")
                ->with("rekomendasi_satker")
                ->with("rekomendasi_satker.rekomendasi")
                ->with("rekomendasi_satker.rekomendasi.temuan")
                ->where("workflow_status", 2)
                ->whereRelation("rekomendasi_satker.satker.unor", "id_unor", "=", session('user')->id_unor)
                ->where("is_last", 1)->get();
            }
            else{
                $data = Level4::with("rekomendasi_satker.satker")
                ->with("rekomendasi_satker.satker.unor")
                ->with("lhp")
                ->with("rekomendasi_satker")
                ->with("rekomendasi_satker.rekomendasi")
                ->with("rekomendasi_satker.rekomendasi.temuan")
                ->where("workflow_status", 2)
                ->where("is_last", 1)->get();
            }
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridPermohonanVerifikasiITJEN');
    }
    
    public function permohonanITJEN($id)
    {   
        $edit = Level4::where("id", $id)->first(); 
        return view('forms.formPermohonanITJEN', compact("edit"));
    }
    
    public function permohonanITJENSave(Request $request)
    {   
        self::$notif = "Permohonan Verifikasi ITJEN Berhasil disimpan";
        self::$type = "success";
        $data = null;
        
        try
        {
            $data = Level4::find($request->id);
            $data->no_surat_permohonan_itjen = $request->no_surat_permohonan_itjen;
            $data->uraian_permohonan_itjen = $request->uraian_permohonan_itjen;
            $data->tanggal_permohonan_itjen = $request->tanggal_permohonan_itjen;
            $data->workflow_status = 4;
            $data->user_permohonan_itjen = session('user')->name;
            
            if(!empty($request->file('file_permohonan')))
            {
                $file_permohonan = $request->file('file_permohonan');
                $file_permohonan_name = 'PermohonanVerifikasiITJEN_'.date("His").'_'.str_replace(' ', '', $file_permohonan->getClientOriginalName());
                $file_permohonan->move('public/assets/upload_file/', $file_permohonan_name);                
                $data->file_permohonan_itjen = $file_permohonan_name;
            }

            $data->save();
        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('permohonan-itjen-form/'.$request->id));
    }

    public function UnorMonitoringBelumMemadai(Request $request)
    {
        if ($request->ajax()) {
            $data = Level4::with("rekomendasi_satker.satker")
            ->with("rekomendasi_satker.satker.unor")
            ->with("lhp")
            ->with("rekomendasi_satker")
            ->with("rekomendasi_satker.rekomendasi")
            ->with("rekomendasi_satker.rekomendasi.temuan")
            ->where("workflow_status", 3)->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridUnorMonitoringBelumMemadai');
    }

    public function UnorMonitoringSudahMemadai(Request $request)
    {
        if ($request->ajax()) {
            $data = Level4::with("rekomendasi_satker.satker")
            ->with("rekomendasi_satker.satker.unor")
            ->with("lhp")
            ->with("rekomendasi_satker")
            ->with("rekomendasi_satker.rekomendasi")
            ->with("rekomendasi_satker.rekomendasi.temuan")
            ->where("workflow_status", 1)->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridUnorMonitoringSudahMemadai');
    }
    
    public function ListUntukPermohnan(Request $request)
    {
        if ($request->ajax()) {
            $data = Level4::with("rekomendasi_satker.satker")
            ->with("rekomendasi_satker.satker.unor")
            ->with("lhp")
            ->with("rekomendasi_satker")
            ->with("rekomendasi_satker.rekomendasi")
            ->with("rekomendasi_satker.rekomendasi.temuan")
            ->where("workflow_status", 1)->get();
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridListPermohonan');
    }

    public function detailTL($id)
    {   
        $edit = Level4::where("id", $id)->first(); 
        $data = Level3::with("rekomendasi.temuan.lhp")->where("id", $edit->id_rekom_satker)->first();
        $satker = Satker::find($data->id_satker);
        $idLHP = $edit->id_lhp;
        $disabled = "disabled";

        
        $infoTL = "";
        $catatanUKI = "";
        $catatanItjen = "";

        if((int) $edit->workflow_status === 3){
            $infoTL = "TL tersebut dikembalikan oleh UNOR/UKI dengan catatan sebagai berikut:";
            $catatanUKI = $edit->catatan_uki;
        }
        else if((int) $edit->workflow_status === 6){
            $infoTL = "TL tersebut dikembalikan oleh ITJEN dengan catatan sebagai berikut:";
            $catatanItjen = $edit->catatan_itjen;
        }
        
        return view('forms.formDetailTL', compact("id", "idLHP", "satker", "edit", "disabled", "data", "infoTL", "catatanUKI", "catatanUKI"));
    }

   

}
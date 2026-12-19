<?php

namespace App\Http\Controllers;

use App\Entity\Satker;
use App\Entity\Unor;
use App\Entity\Level4;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;

class InquiryController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function inquiry()
    {   
        $jenisTemuan = DB::select(DB::raw("SELECT DISTINCT `jenis_temuan` FROM `ptl_dump`"));
        $jenisLHP = DB::select(DB::raw("SELECT DISTINCT `jenis_lhp` from `ptl_dump`"));
        $sqlTagging = "SELECT DISTINCT(`tagging_temuan`) FROM `ptl_dump`
                        ORDER BY `tagging_temuan` ASC";
        $tagging = DB::select(DB::raw($sqlTagging));
        $unor = DB::select(DB::raw("SELECT * FROM `unor`"));
        $satker = DB::select(DB::raw("SELECT * FROM `satker`"));
        $nomorLHP = DB::select(DB::raw("SELECT distinct `nomor_lhp` from `ptl_dump`"));
        $jenisStatus = DB::select(DB::raw("SELECT * FROM status_tl WHERE id>0"));

        return view('reports.filterInquiry', compact("jenisTemuan", "jenisLHP", "tagging", "unor", "satker", "nomorLHP", "jenisStatus"));
    }

    public function inquiryDisplay()
    {   
        return view('reports.inquiryDisplay');
    }

    public function getDataInquiry(Request $request)
    {
        $judul_matriks = $request->judul_matriks;
        $judul_temuan_besar = $request->judul_temuan_besar;
        $rekomendasi_temuan_besar = $request->rekomendasi_temuan_besar;
        $sifat = $request->sifat;
        $tahun1 = $request->tahun1;
        $tahun2 = $request->tahun2;
        $jenis_temuan = $request->jenis_temuan;
        $no_reff_idt = $request->no_reff_idt;
        $nomor_lhp = $request->nomor_lhp;
        $tagging_temuan = $request->tagging_temuan;   
        $status_tlrhp = $request->status_tlrhp;    
        $status_tlsatker = $request->status_tlsatker;         
        $kode_satker_baru = null;
        $unit_organisasi = null;

        if(!empty($request->kode_satker_baru))
        {
            $kode_satker_baru = $request->kode_satker_baru;
        }
        if(!empty($request->unit_organisasi))
        {
            $unit_organisasi = $request->unit_organisasi;
        }

        $sqlStmt = "SELECT `ptl_dump`.* FROM `ptl_dump`
                    JOIN `satker` ON `satker`.`kode`=`ptl_dump`.`kode_satker_baru`
                    WHERE 1=1 ";
       
        if(!empty($request->judul_matriks))
        {
            $sqlStmt.="AND `ptl_dump`.`judul_matriks` LIKE '%".$request->judul_matriks."%' ";
        }

        if(!empty($request->judul_temuan_besar))
        {
            $sqlStmt.="AND `ptl_dump`.`judul_temuan_besar` LIKE '%".$request->judul_temuan_besar."%' ";
        }

        if(!empty($request->rekomendasi_temuan_besar))
        {
            $sqlStmt.="AND `ptl_dump`.`rekomendasi_temuan_besar` LIKE '%".$request->rekomendasi_temuan_besar."%' ";
        }

        if(!empty($request->no_reff_idt))
        {
            $sqlStmt.="AND `ptl_dump`.`no_reff_idt`='".$request->no_reff_idt."'";
        }

        if(!empty($request->sifat))
        {
            if($request->sifat === "Y")
            {
                $sqlStmt.="AND `ptl_dump`.`nilai_rekomendasi_idr`>0 ";
            }
            else{
                $sqlStmt.="AND `ptl_dump`.`nilai_rekomendasi_idr`<=0 ";
            }
        }

        if(!empty($request->jenis_temuan))
        {
            $tags = explode(",", $request->jenis_temuan);
            $sqlStmt .= " AND `ptl_dump`.`jenis_temuan` IN ('" . implode("','", $tags) . "')";
        }

        if(!empty($request->status_tlrhp))
        {
            $tags = explode(",", $request->status_tlrhp);
            $sqlStmt .= " AND `ptl_dump`.`status_siptl` IN ('" . implode("','", $tags) . "')";
        }

        if(!empty($request->status_satker))
        {
            $tags = explode(",", $request->status_satker);
            $sqlStmt .= " AND `ptl_dump`.`status_unor` IN ('" . implode("','", $tags) . "')";
        }

        if (!empty($request->nomor_lhp)) {
            $tags = explode(",", $request->nomor_lhp);
            $sqlStmt .= " AND `ptl_dump`.`nomor_lhp` IN ('" . implode("','", $tags) . "')";
        }

        if(!empty($request->tahun1) && !empty($request->tahun2))
        {
            $sqlStmt.="AND `ptl_dump`.`tahun_lhp_ips`>=".$request->tahun1." AND `ptl_dump`.`tahun_lhp_ips`<=".$request->tahun2." ";
        }
        else if(!empty($request->tahun1) && empty($request->tahun2))
        {
            $sqlStmt.="AND `ptl_dump`.`tahun_lhp_ips`=".$request->tahun1." ";
        }
        else if(empty($request->tahun1) && !empty($request->tahun2))
        {
            $sqlStmt.="AND `ptl_dump`.`tahun_lhp_ips`=".$request->tahun2." ";
        }

        if((int) session('user')->user_level === 5)
        {
            $satker = Satker::where("id", session('user')->id_satker)->first();
            $sqlStmt.="AND `ptl_dump`.`kode_satker_baru`='".$satker->kode."'";
            $kode_satker_baru = $satker->nama;
        }
        else if((int) session('user')->user_level === 2)
        {
            $unor = Unor::where("id", session('user')->id_unor)->first();
            $sqlStmt.="AND `ptl_dump`.`unit_organisasi`='".$unor->singkatan."'";
            $unit_organisasi = $unor->singkatan;
        }
        else if((int) session('user')->user_level === 3)
        {
            $unor = Unor::where("id", session('user')->id_uki)->first();            
            $sqlStmt.="AND `ptl_dump`.`unit_organisasi`='".$unor->singkatan."'";
            $unit_organisasi = $unor->singkatan;
        }
        
        /*
        if(!empty($request->tagging_temuan))
        {
            $sqlStmt.="AND `ptl_dump`.`tagging_temuan`='".$request->tagging_temuan."' ";
        }
        */

        
        if (!empty($request->tagging_temuan)) {
            $tags = explode(",", $request->tagging_temuan);
            $sqlStmt .= " AND `ptl_dump`.`tagging_temuan` IN ('" . implode("','", $tags) . "')";
        }
        
        if (!empty($request->unit_organisasi)) {
            $tags = explode(",", $request->unit_organisasi);
            $sqlStmt .= " AND `ptl_dump`.`unit_organisasi` IN ('" . implode("','", $tags) . "')";
        }
        
        if (!empty($request->kode_satker_baru)) {
            $tags = explode(",", $request->kode_satker_baru);
            $sqlStmt .= " AND `ptl_dump`.`kode_satker_baru` IN ('" . implode("','", $tags) . "')";
        }

        $data = DB::select(DB::raw($sqlStmt));
        
        return view('reports.inquiryLoadData', 
            compact(
                "data",
                "judul_matriks",
                "judul_temuan_besar",
                "rekomendasi_temuan_besar",
                "sifat",
                "tahun1",
                "tahun2",
                "jenis_temuan",
                "no_reff_idt",                
                "nomor_lhp",                
                "tagging_temuan",                
                "kode_satker_baru",                
                "unit_organisasi",
                "status_tlrhp",
                "status_tlsatker"
            ));
    }

}
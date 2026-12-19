<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Entity\Level4;
use App\Entity\Satker;
use App\Entity\Unor;
use App\Entity\StaticStatus;

class HomeController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function mainDashboard()
    { 
        $sqlSimonti = "SELECT
                    count(`ptl_level_3`.`id`) as total_rekomendasi,
                    status_ss.total_ss,
                    status_bs.total_bs,
                    COUNT(`ptl_level_3`.`id`) - (status_ss.total_ss + status_bs.total_bs + status_tptd.total_tptd) as total_bt,
                    status_tptd.total_tptd
                    from `ptl_level_3`
                    join 
                    (
                        select 1 as nilai, count(`ptl_level_4`.id) as total_ss from `ptl_level_4`
                        join `status_tl` on `status_tl`.id=`ptl_level_4`.`id_status_siptl` where `status_tl`.`kode`='SS'
                    ) as status_ss on status_ss.nilai=1
                    join 
                    (
                        select 1 as nilai, count(`ptl_level_4`.id) as total_bs from `ptl_level_4`
                        join `status_tl` on `status_tl`.id=`ptl_level_4`.`id_status_siptl` where `status_tl`.`kode`='BS'
                    ) as status_bs on status_bs.nilai=1
                    JOIN 
                    (
                        SELECT 1 AS nilai, COUNT(`ptl_level_4`.id) AS total_bt FROM `ptl_level_4`
                        JOIN `status_tl` ON `status_tl`.id=`ptl_level_4`.`id_status_siptl` where `status_tl`.`kode`='BT'
                    ) AS status_bt ON status_bt.nilai=1
                    JOIN 
                    (
                        SELECT 1 AS nilai, COUNT(`ptl_level_4`.id) AS total_tptd FROM `ptl_level_4`
                        JOIN `status_tl` ON `status_tl`.id=`ptl_level_4`.`id_status_siptl` where `status_tl`.`kode`='TPTD'
                    ) AS status_tptd ON status_tptd.nilai=1";
        $statusSimonti = DB::select(DB::raw($sqlSimonti))[0];

        $sqlSIPTL = "SELECT 
            count(`ptl_level_4`.`id`) as total,
            j_unor.proses_unor,
            j_uki.proses_uki,
            j_itjen.proses_itjen,
            j_siptl.proses_siptl
            from `ptl_level_4`
            join(		
                select 1 as nilai, count(`ptl_level_4`.`id`) as proses_unor from `ptl_level_4`
                where `ptl_level_4`.`workflow_status` in (0, 2, 3, 7, 8) 		
            ) as j_unor on j_unor.nilai=1	
            JOIN(		
                SELECT 1 AS nilai, COUNT(`ptl_level_4`.`id`) AS proses_uki FROM `ptl_level_4`
                WHERE `ptl_level_4`.`workflow_status` in (1, 6) 		
            ) AS j_uki ON j_uki.nilai=1	
            JOIN(		
                SELECT 1 AS nilai, COUNT(`ptl_level_4`.`id`) AS proses_itjen FROM `ptl_level_4`
                WHERE `ptl_level_4`.`workflow_status` in (4)		
            ) AS j_itjen ON j_itjen.nilai=1	
            JOIN(		
                SELECT 1 AS nilai, COUNT(`ptl_level_4`.`id`) AS proses_siptl FROM `ptl_level_4`
                WHERE `ptl_level_4`.`workflow_status`=5 		
            ) AS j_siptl ON j_siptl.nilai=1";
            $statusSIPTL = DB::select(DB::raw($sqlSIPTL))[0];
        
        $sqlNilaiSimonti = "SELECT 
            IFNULL(SUM(`nilai_tl_idr`),0) AS `nilai_tl_idr`,
            IFNULL(SUM(`nilai_tl_usd`),0) AS `nilai_tl_usd`,
            IFNULL(SUM(`nilai_tl_eu`),0) AS `nilai_tl_eu`,
            IFNULL(SUM(`nilai_uki_idr`),0) AS `nilai_uki_idr`,
            IFNULL(SUM(`nilai_uki_usd`),0) AS `nilai_uki_usd`,
            IFNULL(SUM(`nilai_uki_eu`),0) AS `nilai_uki_eu`,
            IFNULL(SUM(`nilai_itjen_idr`),0) AS `nilai_itjen_idr`,
            IFNULL(SUM(`nilai_itjen_usd`),0) AS `nilai_itjen_usd`,
            IFNULL(SUM(`nilai_itjen_eu`),0) AS `nilai_itjen_eu`
            FROM `ptl_level_4`";
        $nilaiSimonti = DB::select(DB::raw($sqlNilaiSimonti))[0];

        $sqlNilaiSIPTL = "SELECT 
            IFNULL(SUM(`nilai_ss_idr`),0) AS `nilai_ss_idr`,
            IFNULL(SUM(`nilai_ss_usd`),0) AS `nilai_ss_usd`,
            IFNULL(SUM(`nilai_ss_eu`),0) AS `nilai_ss_eu`,
            IFNULL(SUM(`nilai_bs_idr`),0) AS `nilai_bs_idr`,
            IFNULL(SUM(`nilai_bs_usd`),0) AS `nilai_bs_usd`,
            IFNULL(SUM(`nilai_bs_eu`),0) AS `nilai_bs_eu`,
            IFNULL(SUM(`nilai_bt_idr`),0) AS `nilai_bt_idr`,
            IFNULL(SUM(`nilai_bt_usd`),0) AS `nilai_bt_usd`,
            IFNULL(SUM(`nilai_bt_eu`),0) AS `nilai_bt_eu`,
            IFNULL(SUM(`nilai_tptd_idr`),0) AS `nilai_tptd_idr`,
            IFNULL(SUM(`nilai_tptd_usd`),0) AS `nilai_tptd_usd`,
            IFNULL(SUM(`nilai_tptd_eu`),0) AS `nilai_tptd_eu`
            FROM `ptl_level_4`";
        $nilaiSIPTL = DB::select(DB::raw($sqlNilaiSIPTL))[0];

        $dataNew = Level4::reportRekapStatus();
        $dataPerTahun = Level4::reportRekapPerTahun();

        $sqlRekapTop = "SELECT count(distinct `ptl_level_3`.nomor_lhp) AS total_lhp FROM `ptl_level_3`
                        JOIN `satker` ON `satker`.`id`=`ptl_level_3`.`id_satker`
                        JOIN `unor` ON `unor`.`id`=`satker`.`id_unor`";
        
        if((int) session('user')->user_level === 5)
        {
            $sqlRekapTop.= "WHERE `ptl_level_3`.id_satker='".session('user')->id_satker."'";
        }
        else if((int) session('user')->user_level === 2){
            $sqlRekapTop.= "WHERE `satker`.id_unor='".session('user')->id_unor."'";
        }        
        else if((int) session('user')->user_level === 3){
            $sqlRekapTop.= "WHERE `satker`.id_unor='".session('user')->id_uki."'";
        }
        $totalLHP = DB::select(DB::raw($sqlRekapTop))[0];

        
        $dataPRSatkerByJenis = null;
        $dataPRSatkerByIKN = null;
        $dataPRSatkerByAdministrasi = null;
        $dataPRSatkerByUNOR = null;
        $dataPRSatkerByUKI = null;
        $dataPRSatkerByITJEN = null;
        $dataPRSatkerBySIPTL = null;

        if((int) session('user')->user_level === 5)
        {
            $dataPRSatkerByJenis = Level4::PRSatkerQuery("`ptl_dump`.`status_unor` IN ('BS','BT')");
            $dataPRSatkerByIKN = Level4::PRSatkerQuery("`ptl_dump`.`status_unor` IN ('BS','BT') AND `ptl_level_3`.`is_setoran`='ya'");
            $dataPRSatkerByAdministrasi = Level4::PRSatkerQuery("`ptl_dump`.`status_unor` IN ('BS','BT') AND `ptl_level_3`.`is_setoran`='tidak'");
            $dataPRSatkerByUNOR = Level4::PRSatkerQuery("`ptl_dump`.`status_unor` IN ('BS','BT') AND ptl_dump.`status_posisi_dokumen`='Diproses Satker/ SetUnor'");
            $dataPRSatkerByUKI = Level4::PRSatkerQuery("`ptl_dump`.`status_unor` IN ('BS','BT') AND ptl_dump.`status_posisi_dokumen`='Diproses UKI'");
            $dataPRSatkerByITJEN = Level4::PRSatkerQuery("`ptl_dump`.`status_unor` IN ('BS','BT') AND ptl_dump.`status_posisi_dokumen`='Diproses ITJEN'");
            $dataPRSatkerBySIPTL = Level4::PRSatkerQuery("`ptl_dump`.`status_unor` IN ('BS','BT') AND ptl_dump.`status_posisi_dokumen`='Diproses SiPTL'");
        }
        
        //dd($dataNew[0]);


        $queryExtraRekap = "";
        $rekapBindings = [];
        if((int) session('user')->user_level === 5)
        {
            $satker = Satker::where("id", session('user')->id_satker)->first();
            $queryExtraRekap = " WHERE kode_satker_baru = ?";
            $rekapBindings[] = $satker->kode;
        }
        else if((int) session('user')->user_level === 2)
        {
            $unor = Unor::where("id", session('user')->id_unor)->first();
            abort_if(!$unor || blank($unor->singkatan), 403);
            $queryExtraRekap = " WHERE unit_organisasi = ?";
            $rekapBindings[] = $unor->singkatan;
        }
        else if((int) session('user')->user_level === 3)
        {
            $unor = Unor::where("id", session('user')->id_uki)->first();
            abort_if(!$unor || blank($unor->singkatan), 403);
            $queryExtraRekap = " WHERE unit_organisasi = ?";
            $rekapBindings[] = $unor->singkatan;
        }

        $sqlStmtUnor = "SELECT status_tl.`kode`, status_tl.`nama`, status_tl.`color_bg`, b.total as jumlah,
                IFNULL(a.total, 0) as total,  
                IFNULL(100.0 * a.total / NULLIF(b.total, 0), 0) as persen,
                IFNULL(a.nilai_rekomendasi_idr, 0) as nilai_rekomendasi_idr,  
                IFNULL(a.nilai_rekomendasi_usd, 0) as nilai_rekomendasi_usd,  
                IFNULL(a.nilai_rekomendasi_eu, 0) as nilai_rekomendasi_eu  
                from `status_tl`
                LEFT JOIN 
                (
                    SELECT COUNT(DISTINCT(no_reff_idt)) AS total, `status_siptl`,
                    SUM(`nilai_rekomendasi_idr`) as `nilai_rekomendasi_idr`,
                    SUM(`nilai_rekomendasi_usd`) as `nilai_rekomendasi_usd`,
                    SUM(`nilai_rekomendasi_eu`) as `nilai_rekomendasi_eu`
                    FROM `ptl_dump` $queryExtraRekap
                    GROUP BY `status_siptl`
                )  as a on a.status_siptl=`status_tl`.`kode`
                LEFT JOIN (
                    SELECT COUNT(DISTINCT(no_reff_idt)) AS total from `ptl_dump` $queryExtraRekap
                ) as b on 1=1
                where `status_tl`.id>0  order by status_tl.`priority_number` asc";  
        /*
        echo "<pre>";
        echo $sqlStmtUnor;
        echo "</pre>";
        exit();
        */
              
        $dataRekap = DB::select($sqlStmtUnor, array_merge($rekapBindings, $rekapBindings));

        //$dataRekapSIPTL = Level4::reportRekapPerTahun();
        $dataRekapSIPTL = Level4::reportRekapPerTahunNew();

        $dataStatic = StaticStatus::orderBy("id", "ASC")->get();
        
        $staticSS = StaticStatus::where("jenis", "SS")->first();
        $staticBS = StaticStatus::where("jenis", "BS")->first();
        $staticBT = StaticStatus::where("jenis", "BT")->first();
        $staticTPTD = StaticStatus::where("jenis", "TPTD")->first();

        $lastUpdateSql = "SELECT MAX(`tanggal_tl`) AS latest_update FROM `ptl_level_4_siptl`";
        $lastUpdate = DB::select(DB::raw($lastUpdateSql))[0];
        //dd($lastUpdate);
        
        return view('dashboard.homeDashboard', compact("statusSimonti", "statusSIPTL", "nilaiSimonti", 
                                                        "nilaiSIPTL", "dataNew", "dataPerTahun", "dataPRSatkerByJenis", 
                                                        "dataPRSatkerByIKN", "dataPRSatkerByAdministrasi", "dataPRSatkerByUNOR",
                                                        "dataPRSatkerByUKI", "dataPRSatkerByITJEN", "dataPRSatkerBySIPTL", "totalLHP", 
                                                        "dataRekap", "dataRekapSIPTL", "dataStatic", "staticSS", "staticBS", "staticBT", "staticTPTD", "lastUpdate"));
    
    
    
    }
    
    public function bukaTiket()
    {
        return view('forms.formBukaTiket');
        
    }

}

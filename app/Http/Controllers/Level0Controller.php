<?php

namespace App\Http\Controllers;
use App\Entity\Level0;
use App\Entity\JenisLHP;
use App\Entity\JenisTemuan;
use App\Entity\Satker;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class Level0Controller extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax())
        {
            if ((int) session('user')->user_level === 5) {
                $satker = Satker::where("id", session('user')->id_satker)->first();

                // Query utama untuk pivot data LHP
                $CaseQuery = "
                    SELECT 
                        ptl_level_0.id AS id_lhp,
                        p.nomor_lhp,
                        p.tahun_lhp_ips AS tahun,
                        p.kode_satker_baru,

                        -- Pivot jumlah per status_unor
                        SUM(CASE WHEN p.status_unor = 'SS' THEN 1 ELSE 0 END) AS SS,
                        SUM(CASE WHEN p.status_unor = 'TPTD' THEN 1 ELSE 0 END) AS TPTD,
                        SUM(CASE WHEN p.status_unor = 'BS' THEN 1 ELSE 0 END) AS BS,
                        SUM(CASE WHEN p.status_unor = 'BT' THEN 1 ELSE 0 END) AS BT,

                        COUNT(DISTINCT p.no_reff_idt) AS jumlah,

                        -- Pivot jumlah per posisi dokumen
                        SUM(CASE WHEN p.status_posisi_dokumen = 'Diproses Satker/ SetUnor' THEN 1 ELSE 0 END) AS UNOR,
                        SUM(CASE WHEN p.status_posisi_dokumen = 'Diproses UKI' THEN 1 ELSE 0 END) AS UKI,
                        SUM(CASE WHEN p.status_posisi_dokumen = 'Diproses ITJEN' THEN 1 ELSE 0 END) AS ITJEN,

                        -- Status_unor final
                        CASE 
                            WHEN SUM(p.status_unor = 'SS') > 0 
                                AND SUM(p.status_unor = 'BS') < 1 
                                AND SUM(p.status_unor = 'BT') < 1 
                                AND SUM(p.status_unor = 'TPTD') < 1 
                            THEN 'SS'
                            WHEN SUM(p.status_unor = 'BT') > 0 
                                AND SUM(p.status_unor = 'BS') < 1 
                                AND SUM(p.status_unor = 'SS') < 1  
                                AND SUM(p.status_unor = 'TPTD') < 1 
                            THEN 'BT'
                            WHEN SUM(p.status_unor = 'TPTD') > 0  
                                AND SUM(p.status_unor = 'BS') < 1  
                                AND SUM(p.status_unor = 'BT') < 1 
                                AND SUM(p.status_unor = 'SS') < 1 
                            THEN 'TPTD'
                            ELSE 'BS' 
                        END AS status_unor,

                        -- Status posisi dokumen final
                        CASE
                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') > 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') <= 0
                                AND (
                                    SUM(p.status_posisi_dokumen = 'Diproses UKI') >= 0 
                                    OR SUM(p.status_posisi_dokumen = 'Diproses ITJEN') >= 0 
                                )
                            THEN 'Diproses Satker/ SetUnor'

                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') > 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses UKI') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses ITJEN') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') <= 0
                            THEN 'Diproses Satker/ SetUnor'

                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses UKI') > 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses ITJEN') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') <= 0
                            THEN 'Diproses UKI'

                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses UKI') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses ITJEN') > 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') <= 0
                            THEN 'Diproses ITJEN'      

                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses UKI') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses ITJEN') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') > 0
                            THEN 'Diproses SiPTL'

                            WHEN		    
                                SUM(p.status_posisi_dokumen = 'Diproses SiPTL') > 0
                                AND (
                                    SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') >= 0 
                                    OR SUM(p.status_posisi_dokumen = 'Diproses UKI') >= 0 
                                    OR SUM(p.status_posisi_dokumen = 'Diproses ITJEN') >= 0
                                )
                            THEN 'Diproses SiPTL'
                        END AS status_posisi_dokumen

                    FROM ptl_dump p
                    JOIN ptl_level_0 ON ptl_level_0.nomor_lhp = p.nomor_lhp
                    WHERE p.kode_satker_baru = '".$satker->kode."'
                    GROUP BY 
                        p.nomor_lhp, p.unit_organisasi, p.kode_satker_baru
                ";

                // Query akhir buat gabung semua hasil pivot di atas
                $sqlStmt = "SELECT 
                        @a:=@a+1 as serial_number, a.* from (
                        select ptl_level_0.id,
                        ptl_level_0.`id_jenis_lhp`,
                        ptl_level_0.`description`,
                        `jenis_lhp`.`nama` AS nama_jenis,
                        p.nomor_lhp,
                        p.tahun_lhp_ips AS tahun,
                        p.kode_satker_baru,

                        -- Pivot jumlah per status_unor
                        SUM(CASE WHEN p.status_unor = 'SS' THEN 1 ELSE 0 END) AS status_ss,
                        SUM(CASE WHEN p.status_unor = 'TPTD' THEN 1 ELSE 0 END) AS status_tptd,
                        SUM(CASE WHEN p.status_unor = 'BS' THEN 1 ELSE 0 END) AS status_bs,
                        SUM(CASE WHEN p.status_unor = 'BT' THEN 1 ELSE 0 END) AS status_bt,

                        COUNT(DISTINCT p.no_reff_idt) AS total_rekomendasi,

                        -- Pivot jumlah per posisi dokumen
                        SUM(CASE WHEN p.status_posisi_dokumen = 'Diproses Satker/ SetUnor' THEN 1 ELSE 0 END) AS status_unor,
                        SUM(CASE WHEN p.status_posisi_dokumen = 'Diproses UKI' THEN 1 ELSE 0 END) AS status_uki,
                        SUM(CASE WHEN p.status_posisi_dokumen = 'Diproses ITJEN' THEN 1 ELSE 0 END) AS status_itjen,

                        -- Logika status_unor final
                        CASE 
                            WHEN SUM(p.status_unor = 'SS') > 0 
                                AND SUM(p.status_unor = 'BS') < 1 
                                AND SUM(p.status_unor = 'BT') < 1 
                                AND SUM(p.status_unor = 'TPTD') < 1 
                            THEN 'SS'
                            WHEN SUM(p.status_unor = 'BT') > 0 
                                AND SUM(p.status_unor = 'BS') < 1 
                                AND SUM(p.status_unor = 'SS') < 1  
                                AND SUM(p.status_unor = 'TPTD') < 1 
                            THEN 'BT'
                            WHEN SUM(p.status_unor = 'TPTD') > 0  
                                AND SUM(p.status_unor = 'BS') < 1  
                                AND SUM(p.status_unor = 'BT') < 1 
                                AND SUM(p.status_unor = 'SS') < 1 
                            THEN 'TPTD'
                            ELSE 'BS' 
                        END AS status_unor_final,

                        -- Logika posisi dokumen final
                        CASE
                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') > 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') <= 0
                                AND (
                                    SUM(p.status_posisi_dokumen = 'Diproses UKI') >= 0 
                                    OR SUM(p.status_posisi_dokumen = 'Diproses ITJEN') >= 0 
                                )
                            THEN 'Diproses Satker/ SetUnor'

                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') > 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses UKI') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses ITJEN') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') <= 0
                            THEN 'Diproses Satker/ SetUnor'

                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses UKI') > 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses ITJEN') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') <= 0
                            THEN 'Diproses UKI'

                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses UKI') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses ITJEN') > 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') <= 0
                            THEN 'Diproses ITJEN'      

                            WHEN
                                SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses UKI') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses ITJEN') <= 0 
                                AND SUM(p.status_posisi_dokumen = 'Diproses SiPTL') > 0
                            THEN 'Diproses SiPTL'

                            WHEN		    
                                SUM(p.status_posisi_dokumen = 'Diproses SiPTL') > 0
                                AND (
                                    SUM(p.status_posisi_dokumen = 'Diproses Satker/ SetUnor') >= 0 
                                    OR SUM(p.status_posisi_dokumen = 'Diproses UKI') >= 0 
                                    OR SUM(p.status_posisi_dokumen = 'Diproses ITJEN') >= 0
                                )
                            THEN 'Diproses SiPTL'
                        END AS status_posisi_dokumen

                    FROM ptl_dump p
                    JOIN ptl_level_0 ON ptl_level_0.nomor_lhp=p.nomor_lhp 
                    join `jenis_lhp` on `jenis_lhp`.`id`=`ptl_level_0`.`id_jenis_lhp`
                    WHERE p.kode_satker_baru = '898004'
                    GROUP BY 
                        p.`nomor_lhp`, p.`unit_organisasi`, p.`kode_satker_baru`
                    ORDER BY CAST(p.tahun_lhp_ips as UNSIGNED) DESC

                    ) as a join (SELECT @a:= 0) as b on 1=1";

                $data = DB::select(DB::raw($sqlStmt));
            }

            else{
                $sqlStmt = "SELECT  @a:=@a+1 as serial_number, a.* FROM (
                    SELECT `jenis_lhp`.`nama` AS nama_jenis, 
                    IFNULL(lhp_ss.jumlah, 0) AS status_ss,
                    IFNULL(lhp_bs.jumlah, 0) AS status_bs,
                    IFNULL(lhp_bt.jumlah, 0) AS status_bt,
                    IFNULL(lhp_tptd.jumlah, 0) AS status_tptd,
                    IFNULL(lhp_unor.jumlah, 0) AS status_unor,
                    IFNULL(lhp_uki.jumlah, 0) AS status_uki,
                    IFNULL(lhp_itjen.jumlah, 0) AS status_itjen,
                    `ptl_level_0`.* FROM `ptl_level_0`
                    
                    JOIN `jenis_lhp` ON `jenis_lhp`.id = `ptl_level_0`.`id_jenis_lhp`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`id_status_siptl`=3 GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_ss ON lhp_ss.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`id_status_siptl`=1 GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_bs ON lhp_bs.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`id_status_siptl`=2 GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_bt ON lhp_bt.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`id_status_siptl`=4 GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_tptd ON lhp_tptd.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`workflow_status` IN (0, 3) GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_unor ON lhp_unor.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`workflow_status` IN (1, 6) GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_uki ON lhp_uki.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`workflow_status` IN (2) GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_itjen ON lhp_itjen.id_lhp=`ptl_level_0`.`id` ORDER by CAST(ptl_level_0.`tahun` as UNSIGNED) DESC
                ) as a join (SELECT @a:= 0) as b on 1=1";
                $data = DB::select(DB::raw($sqlStmt));
            }
            
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridLevel0');
    }

    /* yang lama
    public function index(Request $request)
    {
        if ($request->ajax())
        {
            if((int) session('user')->user_level === 5)
            {
                $satker = Satker::where("id", session('user')->id_satker)->first();
                $id_satker = $satker->id;
                
                $CaseQuery = "
                        SELECT 
                        distinct ptl_dump.`nomor_lhp`, ptl_level_0.id as id_lhp, 
                        CASE 
                                WHEN SUM( `status_unor` = 'SS' ) > 0 AND SUM( `status_unor` = 'BS' ) < 1 AND SUM( `status_unor` = 'BT' ) < 1 AND SUM( `status_unor` = 'TPTD' ) < 1 
                                THEN 'SS' 
                                
                                WHEN SUM( `status_unor` = 'BT' ) > 0 AND SUM( `status_unor` = 'BS' ) < 1 AND SUM( `status_unor` = 'SS' ) < 1  AND SUM( `status_unor` = 'TPTD' ) < 1 
                                THEN 'BT'
                                
                                WHEN SUM( `status_unor` = 'TPTD' ) > 0  AND SUM( `status_unor` = 'BS' ) < 1  AND SUM( `status_unor` = 'BT' ) < 1 AND SUM( `status_unor` = 'SS' ) < 1 
                                THEN 'TPTD'
                                
                                ELSE 'BS' 
                        END AS `status_unor`,
                        CASE
                            WHEN
                                SUM(`status_posisi_dokumen` ='Diproses Satker/ SetUnor') > 0 
                                and
                                SUM(`status_posisi_dokumen` ='Diproses SiPTL') <= 0
                                and (
                                    
                                    SUM(`status_posisi_dokumen` ='Diproses UKI') >= 0 
                                    OR SUM(`status_posisi_dokumen` ='Diproses ITJEN') >= 0 
                                )
                                
                            THEN 'Diproses Satker/ SetUnor'
                            
                            WHEN
                                SUM(`status_posisi_dokumen` ='Diproses Satker/ SetUnor') > 0 
                                AND SUM(`status_posisi_dokumen` ='Diproses UKI') <= 0 
                                AND SUM(`status_posisi_dokumen` ='Diproses ITJEN') <= 0 
                                AND SUM(`status_posisi_dokumen` ='Diproses SiPTL') <= 0
                            THEN 'Diproses Satker/ SetUnor'
                            
                            WHEN
                                SUM(`status_posisi_dokumen` ='Diproses Satker/ SetUnor') <= 0 
                                AND SUM(`status_posisi_dokumen` ='Diproses UKI') > 0 
                                AND SUM(`status_posisi_dokumen` ='Diproses ITJEN') <= 0 
                                AND SUM(`status_posisi_dokumen` ='Diproses SiPTL') <= 0
                            THEN 'Diproses UKI'
                            
                            WHEN
                                SUM(`status_posisi_dokumen` ='Diproses Satker/ SetUnor') <= 0 
                                AND SUM(`status_posisi_dokumen` ='Diproses UKI') <= 0 
                                AND SUM(`status_posisi_dokumen` ='Diproses ITJEN') > 0 
                                AND SUM(`status_posisi_dokumen` ='Diproses SiPTL') <= 0
                            THEN 'Diproses ITJEN'      
                            
                            WHEN
                                SUM(`status_posisi_dokumen`='Diproses Satker/ SetUnor') <= 0 
                                AND SUM(`status_posisi_dokumen`='Diproses UKI') <= 0 
                                AND SUM(`status_posisi_dokumen`='Diproses ITJEN') <= 0 
                                AND SUM(`status_posisi_dokumen`='Diproses SiPTL') > 0
                            THEN 'Diproses SiPTL'
                            WHEN		    
                                SUM(`status_posisi_dokumen` ='Diproses SiPTL') > 0
                                and (SUM(`status_posisi_dokumen` ='Diproses Satker/ SetUnor') >= 0 
                                or SUM(`status_posisi_dokumen` ='Diproses UKI') >= 0 
                                or SUM(`status_posisi_dokumen` ='Diproses ITJEN') >= 0)
                            THEN 'Diproses SiPTL'     
                        END as status_posisi_dokumen,
                        count(distinct `no_reff_idt`) as jumlah
                        from `ptl_dump` join ptl_level_0 on ptl_level_0.nomor_lhp=ptl_dump.nomor_lhp 
                        WHERE `kode_satker_baru`='".$satker->kode."'
                        group by ptl_dump.`nomor_lhp`, ptl_dump.`unit_organisasi`, ptl_dump.`kode_satker_baru`
                    ";

                //echo $CaseQuery;

                $sqlStmt = "SELECT  @a:=@a+1 as serial_number, a.* FROM (
                                SELECT `jenis_lhp`.`nama` AS nama_jenis, `main`.*, 
                                IFNULL(lhp_ss.jumlah, 0) AS status_ss,
                                IFNULL(lhp_bs.jumlah, 0) AS status_bs,
                                IFNULL(lhp_bt.jumlah, 0) AS status_bt,
                                IFNULL(lhp_tptd.jumlah, 0) AS status_tptd,
                                IFNULL(lhp_unor.jumlah, 0) AS status_unor,
                                IFNULL(lhp_uki.jumlah, 0) AS status_uki,
                                IFNULL(lhp_itjen.jumlah, 0) AS status_itjen 
                                FROM
                                (
                                    SELECT DISTINCT `ptl_level_0`.`id_jenis_lhp`, `ptl_level_0`.`nomor_lhp`, `ptl_level_0`.`description`, `ptl_level_0`.`id`,
                                    `ptl_level_0`.`tahun`
                                    FROM `ptl_level_0`
                                    JOIN `ptl_level_3` ON `ptl_level_3`.`id_lhp`=`ptl_level_0`.`id` AND `ptl_level_3`.`id_satker`='".session('user')->id_satker."'
                                ) AS `main`
                                JOIN `jenis_lhp` ON `jenis_lhp`.id = `main`.`id_jenis_lhp`
                                LEFT JOIN (
                                $CaseQuery
                                ) AS lhp_ss ON lhp_ss.id_lhp=main.id AND lhp_ss.status_unor='SS' 
                                LEFT JOIN (
                                    $CaseQuery
                                ) AS lhp_bs ON lhp_bs.id_lhp=main.id AND lhp_bs.status_unor='BS' 
                                LEFT JOIN (
                                    $CaseQuery
                                ) AS lhp_bt ON lhp_bt.id_lhp=main.id AND lhp_bt.status_unor='BT' 
                                LEFT JOIN (
                                    $CaseQuery
                                ) AS lhp_tptd ON lhp_tptd.id_lhp=main.id AND lhp_tptd.status_unor='TPTD' 
                                LEFT JOIN (
                                    $CaseQuery
                                ) AS lhp_unor ON lhp_unor.id_lhp=main.id AND lhp_unor.status_unor='BS' AND lhp_unor.status_posisi_dokumen='Diproses Satker/ SetUnor'
                                LEFT JOIN (
                                    $CaseQuery
                                ) AS lhp_uki ON lhp_uki.id_lhp=main.id AND lhp_uki.status_unor='BS' AND lhp_uki.status_posisi_dokumen='Diproses UKI'
                                LEFT JOIN (
                                    $CaseQuery
                                ) AS lhp_itjen ON lhp_itjen.id_lhp=lhp_uki.id_lhp AND lhp_itjen.status_unor='BS' AND lhp_itjen.status_posisi_dokumen='Diproses SiPTL'
                                
                                ORDER by CAST(main.`tahun` as UNSIGNED) DESC
                            ) as a join (SELECT @a:= 0) as b on 1=1";
                $data = DB::select(DB::raw($sqlStmt));
            }
            else{
                $sqlStmt = "SELECT  @a:=@a+1 as serial_number, a.* FROM (
                    SELECT `jenis_lhp`.`nama` AS nama_jenis, 
                    IFNULL(lhp_ss.jumlah, 0) AS status_ss,
                    IFNULL(lhp_bs.jumlah, 0) AS status_bs,
                    IFNULL(lhp_bt.jumlah, 0) AS status_bt,
                    IFNULL(lhp_tptd.jumlah, 0) AS status_tptd,
                    IFNULL(lhp_unor.jumlah, 0) AS status_unor,
                    IFNULL(lhp_uki.jumlah, 0) AS status_uki,
                    IFNULL(lhp_itjen.jumlah, 0) AS status_itjen,
                    `ptl_level_0`.* FROM `ptl_level_0`
                    
                    JOIN `jenis_lhp` ON `jenis_lhp`.id = `ptl_level_0`.`id_jenis_lhp`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`id_status_siptl`=3 GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_ss ON lhp_ss.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`id_status_siptl`=1 GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_bs ON lhp_bs.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`id_status_siptl`=2 GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_bt ON lhp_bt.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`id_status_siptl`=4 GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_tptd ON lhp_tptd.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`workflow_status` IN (0, 3) GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_unor ON lhp_unor.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`workflow_status` IN (1, 6) GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_uki ON lhp_uki.id_lhp=`ptl_level_0`.`id`
                    LEFT JOIN (
                        SELECT `ptl_level_4`.`id_lhp`, COUNT(`ptl_level_4`.`id`) AS jumlah 
                        FROM `ptl_level_4`
                        WHERE `ptl_level_4`.`workflow_status` IN (2) GROUP BY `ptl_level_4`.`id_lhp`
                    ) AS lhp_itjen ON lhp_itjen.id_lhp=`ptl_level_0`.`id` ORDER by CAST(ptl_level_0.`tahun` as UNSIGNED) DESC
                ) as a join (SELECT @a:= 0) as b on 1=1";
                $data = DB::select(DB::raw($sqlStmt));
            }
            
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridLevel0');
    }
    */

    public function form($id)
    {
        $data = Level0::find($id);
        return view('forms.formUpdateLHP', compact("id", "data"));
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
            if(!empty($request->id))
            {   
                $id = $request->id;
                $accessType = "edit_data";
            
                $data = Permohonan::find($request->id);
                $data->modified_date = date("Y-m-d H:i:s");
                $data->modified_user = session('user')->name;
            }
            else{
                $data = new Permohonan;
                $data->add_date = date("Y-m-d H:i:s");
                $data->add_user = session('user')->name;
            }

            $data->id_jenis_lhp = $request->id_jenis_lhp;
            $data->id_jenis_temuan = $request->id_jenis_temuan;
            $data->id_satker = $request->id_satker;
            $data->tanggal_permohonan = $request->tanggal_permohonan;
            $data->nomor_lhp = $request->nomor_lhp;
            $data->no_reff_lhp = $request->no_reff_lhp;
            $data->no_reff_idt = $request->no_reff_idt;
            $data->tahun_lhp_ips = $request->tahun_lhp_ips;
            $data->tahun_lhp = $request->tahun_lhp;
            $data->judul_matriks = $request->judul_matriks;
            $data->judul_temuan_besar = $request->judul_temuan_besar;
            $data->rekomendasi_temuan_besar = $request->rekomendasi_temuan_besar;
            $data->balai = $request->balai;
            $data->nilai_rekomendasi_idr = str_replace(",", "", $request->nilai_rekomendasi_idr);
            $data->nilai_rekomendasi_usd = str_replace(",", "", $request->nilai_rekomendasi_usd);
            $data->nilai_rekomendasi_eu = str_replace(",", "", $request->nilai_rekomendasi_eu);
            $data->workflow_status = $workFlowStatus;
            
            if(!empty($request->file('file1')))
            {
                $file1 = $request->file('file1');
                $file1_name = str_replace(' ', '', $file1->getClientOriginalName()).'_'.date("His").".".$file1->getClientOriginalExtension();
                $file1->move('public/assets/upload_file/', $file1_name);                
                $data->file1 = $file1_name;             
                $data->info_file1 = $request->info_file1;
            }

            if(!empty($request->file('file2')))
            {
                $file2 = $request->file('file2');
                $file2_name = str_replace(' ', '', $file2->getClientOriginalName()).'_'.date("His").".".$file2->getClientOriginalExtension();
                $file2->move('public/assets/upload_file/', $file1_name);                
                $data->file2 = $file2_name;             
                $data->info_file2 = $request->info_file2;
            }

            if(!empty($request->file('file3')))
            {
                $file3 = $request->file('file1');
                $file3_name = str_replace(' ', '', $file3->getClientOriginalName()).'_'.date("His").".".$file3->getClientOriginalExtension();
                $file3->move('public/assets/upload_file/', $file3_name);                
                $data->file3 = $file3_name;             
                $data->info_file3 = $request->info_file3;
            }

            if(!empty($request->file('file4')))
            {
                $file4 = $request->file('file4');
                $file4_name = str_replace(' ', '', $file4->getClientOriginalName()).'_'.date("His").".".$file4->getClientOriginalExtension();
                $file4->move('public/assets/upload_file/', $file4_name);                
                $data->file4 = $file4_name;             
                $data->info_file4 = $request->info_file4;
            }

            if(!empty($request->file('file5')))
            {
                $file5 = $request->file('file5');
                $file5_name = str_replace(' ', '', $file5->getClientOriginalName()).'_'.date("His").".".$file5->getClientOriginalExtension();
                $file5->move('public/assets/upload_file/', $file5_name);                
                $data->file5 = $file5_name;             
                $data->info_file5 = $request->info_file5;
            }
            
            $data->save();
            if(empty($request->id))
            {
                $id = $data->id;
            }

            GlobalVars::writeLog($accessType, "ptl_1_satker", "id", $data->id);

            if((int) $workFlowStatus > 0)
            {
                self::saveToNext($id);
            }

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/permohonan-form'));
    }

    public function saveToNext($id)
    {
        $data = new Approval;
        $data->id_ptl_1 = $id;
        $data->tanggal_submit = date("Y-m-d H:i:s");
        $data->workflow_status = 0;
        $data->add_date = date("Y-m-d H:i:s");
        $data->add_user = session('user')->name;
        $output = $data->save();
        
        $addT = session("config")->target_tl;
        $reff = Permohonan::find($id);
        $reff->target_selesai = date('Y-m-d', strtotime('+'.$addT.' months'));
        $reff->save();
        return $output;
    }

    public function submitTrans($id)
    {
        self::$notif = "Data berhasil disubmit ke step berikutnya";
        self::$type = "success";

        try
        {            
            self::saveToNext($id);
            $data = Permohonan::find($id);
            $data->workflow_status = 1;
            $data->save();
        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disubmit";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/permohonan'));        
    }

    public function delete($id = null)
    {
        self::$notif = "Data berhasil dihapus";
        self::$type = "success";

        try
        {            
            GlobalVars::writeLog("delete_data", "ptl_1_satker", "id", $id);            
            $data = Permohonan::where("id", $id)->first();
            $data->is_active = 0;
            $data->deleted_date = date("Y-m-d H:i:s");
            $data->deleted_user = session('user')->name;
            $data->save();
        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal dihapus";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/permohonan'));
    }

}

<?php

namespace App\Http\Controllers;

use App\Entity\Satker;
use App\Entity\Unor;
use App\Entity\Level4;
use App\Services\QueryIrisanService;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;

class ReportingController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function reportSIPTL()
    {   
        $data = Level4::reportRekapPerTahun();
        return view('reports.reportRekapSIPTL', compact("data"));
    }

    public function reportRekapRekomendasi($nilaiDari = null, $nilaiHingga = null)
    {
        $nilaiDari = request()->query('nilai_dari', $nilaiDari);
        $nilaiHingga = request()->query('nilai_hingga', $nilaiHingga);
        $filters = ['nilai_dari' => $nilaiDari, 'nilai_hingga' => $nilaiHingga];
        $rules = ['nullable', 'regex:/^\d+(?:\.\d{1,2})?$/D'];
        $upperRules = $rules;
        if ($nilaiDari !== null && $nilaiDari !== '') {
            $rules[] = 'numeric';
            $upperRules[] = 'numeric';
            $upperRules[] = 'gte:nilai_dari';
        }
        validator($filters, ['nilai_dari' => $rules, 'nilai_hingga' => $upperRules])->validate();

        $user = session('user');
        $scope = DB::table('ptl_dump');
        if ((int) $user->user_level === 5) {
            $scope->where('kode_satker_baru', Satker::findOrFail($user->id_satker)->kode);
        } elseif (in_array((int) $user->user_level, [2, 3], true)) {
            $id = (int) $user->user_level === 2 ? $user->id_unor : $user->id_uki;
            $unit = Unor::findOrFail($id);
            abort_if(blank($unit->singkatan), 403);
            $scope->where('unit_organisasi', $unit->singkatan);
        }
        foreach (['>=' => $nilaiDari, '<=' => $nilaiHingga] as $op => $limit) {
            if ($limit !== null && $limit !== '') {
                $scope->where('nilai_rekomendasi_idr', $op, $limit);
            }
        }
        $source = $scope->toSql();
        $bindings = $scope->getBindings();

        $sqlStmt = "SELECT status_tl.`kode`, status_tl.`nama`, status_tl.`color_bg`, b.total as jumlah,
                IFNULL(a.total, 0) as total,  
                IFNULL(100.0 * a.total / NULLIF(b.total, 0), 0) as persen,
                IFNULL(a.nilai_rekomendasi_idr, 0) as nilai_rekomendasi_idr,  
                IFNULL(a.nilai_rekomendasi_usd, 0) as nilai_rekomendasi_usd,  
                IFNULL(a.nilai_rekomendasi_eu, 0) as nilai_rekomendasi_eu,
                IFNULL(a.nilai_rekomendasi_krw, 0) as nilai_rekomendasi_krw
                from `status_tl`
                LEFT JOIN 
                (
                    SELECT COUNT(DISTINCT(no_reff_idt)) AS total, `status_siptl`,
                    SUM(`nilai_rekomendasi_idr`) as `nilai_rekomendasi_idr`,
                    SUM(`nilai_rekomendasi_usd`) as `nilai_rekomendasi_usd`,
                    SUM(`nilai_rekomendasi_eu`) as `nilai_rekomendasi_eu`,
                    SUM(`nilai_rekomendasi_krw`) as `nilai_rekomendasi_krw`
                    FROM ($source) filtered
                    GROUP BY `status_siptl`
                )  as a on a.status_siptl=`status_tl`.`kode`
                LEFT JOIN (
                    SELECT COUNT(DISTINCT(no_reff_idt)) AS total from ($source) filtered
                ) as b on 1=1
                where `status_tl`.id>0  order by status_tl.`priority_number` asc";       
        
        $data = DB::select($sqlStmt, array_merge($bindings, $bindings));
        return view('reports.reportRekapRekomendasi', compact("data", "nilaiDari", "nilaiHingga"));
    }

    public function reportRekapStatus($tahunDari = null, $tahunHingga = null)
    {
        $data = Level4::reportRekapStatus($tahunDari, $tahunHingga);
        return view('reports.reportRekapStatus', compact("data", "tahunDari", "tahunHingga"));
    }

    public function reportRekapStatusDashboard()
    {
        $data = Level4::reportRekapStatus();
        $data2 = Level4::reportRekapStatusNilai();
        return view('reports.reportRekapStatus2', compact("data", "data2"));
    }


    public function reportRekapStatusPerSatker($idUnor = null, $tahunDari = null, $tahunHingga = null)
    {
        $user = auth()->user();
        $level = (int) $user->user_level;
        if ($level !== 1) {
            $unitId = $level === 2 ? $user->id_unor : ($level === 3 ? $user->id_uki : null);
            if ($level === 5) {
                $unitId = Satker::findOrFail($user->id_satker)->id_unor;
            }
            abort_unless($unitId && (string) $idUnor === (string) $unitId, 403);
        }
        abort_unless(ctype_digit((string) $idUnor) && (int) $idUnor > 0, 404);
        foreach ([$tahunDari, $tahunHingga] as $year) {
            abort_if($year !== null && !preg_match('/^[0-9]{4}$/D', $year), 422);
        }

        $sqlTahun = "";
        $sqlTahun2 = "";
        if(!empty($tahunDari) && !empty($tahunHingga))
        {
            $sqlTahun = "WHERE `ptl_dump`.`tahun_lhp_ips`>='".$tahunDari."' AND `ptl_dump`.`tahun_lhp_ips`<='".$tahunHingga."'";
            $sqlTahun2 = "AND `ptl_dump`.`tahun_lhp_ips`>='".$tahunDari."' AND `ptl_dump`.`tahun_lhp_ips`<='".$tahunHingga."'";
        }

        $DataUnor = Unor::find($idUnor);
        $CaseQuery = "
            SELECT 
            `kode_satker_baru`,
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
            end as status_posisi_dokumen,
            count(distinct `no_reff_idt`) as jumlah
            from `ptl_dump`
            $sqlTahun
            group by `no_reff_idt`, `unit_organisasi`, `kode_satker_baru`
        ";


        $queryExtra = "";
        if((int) session('user')->user_level === 5)
        {
            $satker = Satker::where("id", session('user')->id_satker)->first();
            $queryExtra =" where `kode_satker_baru`='".$satker->kode."'";
        }
        else if((int) session('user')->user_level === 2)
        {
            $unor = Unor::where("id", session('user')->id_unor)->first();
            $queryExtra =" where `unit_organisasi`='".$unor->singkatan."'";
        }
        else if((int) session('user')->user_level === 3)
        {
            $unor = Unor::where("id", session('user')->id_uki)->first();
            $queryExtra =" where `unit_organisasi`='".$unor->singkatan."'";
        }
        
        $sqlStmt = "SELECT 
                        total.kode_satker_baru as kode_satker,
                        satker_table.nama as nama_satker,
                        total.jumlah as `TOTAL_REKOMENDASI`,
                        IFNULL(ss.jumlah,0) as `SS`,
                        IFNULL(tptd.jumlah,0) AS `TPTD`,
                        IFNULL(bs_satker.jumlah,0) AS `BS_SATKER`,
                        IFNULL(bs_uki.jumlah,0) AS `BS_UKI`,
                        IFNULL(bs_itjen.jumlah,0) AS `BS_ITJEN`,
                        IFNULL(bs_siptl.jumlah,0) AS `BS_SIPTL`,
                        IFNULL(bs.jumlah,0) AS `BS`,
                        IFNULL(bt_satker.jumlah,0) AS `BT_SATKER`,
                        IFNULL(bt_uki.jumlah,0) AS `BT_UKI`,
                        IFNULL(bt_itjen.jumlah,0) AS `BT_ITJEN`,
                        IFNULL(bt_siptl.jumlah,0) AS `BT_SIPTL`,
                        IFNULL(bt.jumlah,0) AS `BT`
                        from (
                            SELECT `kode_satker_baru`, COUNT(DISTINCT no_reff_idt)  as jumlah from `ptl_dump`
                            $queryExtra
                            GROUP BY `kode_satker_baru`
                        ) as total

                        LEFT JOIN(
                        
                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah  FROM (
                                $CaseQuery  
                            ) as a where a.status_unor='SS' group by a.kode_satker_baru
                        
                        ) as ss on ss.`kode_satker_baru`=total.`kode_satker_baru`
                        LEFT JOIN (
                        
                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery 
                            ) as a where a.status_unor='TPTD' group by a.kode_satker_baru
                        
                        ) as tptd on tptd.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (
                        
                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                               $CaseQuery 
                            ) as a where a.status_unor='BS' group by a.kode_satker_baru
                                                    
                        ) AS bs ON bs.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (
                        
                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses Satker/ SetUnor' 
                            group by a.kode_satker_baru
                        
                        ) AS bs_satker ON bs_satker.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (

                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses UKI' 
                            group by a.kode_satker_baru
                        
                        ) AS bs_uki ON bs_uki.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (

                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses ITJEN' 
                            group by a.kode_satker_baru
                        
                        ) AS bs_itjen ON bs_itjen.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (
                            
                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses SiPTL' 
                            group by a.kode_satker_baru
                        
                        ) AS bs_siptl ON bs_siptl.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (

                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' group by a.kode_satker_baru
                        
                        ) AS bt ON bt.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (

                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses Satker/ SetUnor' 
                            group by a.kode_satker_baru
                        
                        ) AS bt_satker ON bt_satker.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (

                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses UKI' 
                            group by a.kode_satker_baru
                            
                        ) AS bt_uki ON bt_uki.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (

                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses ITJEN' 
                            group by a.kode_satker_baru
                        
                        ) AS bt_itjen ON bt_itjen.kode_satker_baru=total.kode_satker_baru
                        LEFT JOIN (

                            SELECT a.kode_satker_baru, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses SiPTL' 
                            group by a.kode_satker_baru
	
                    ) AS bt_siptl ON bt_siptl.kode_satker_baru=total.kode_satker_baru
                    LEFT JOIN satker as satker_table on satker_table.kode=total.kode_satker_baru 
                    where satker_table.id_unor='".$idUnor."' and satker_table.is_active=1";
        $data = DB::select(DB::raw($sqlStmt));
        return view('reports.reportRekapStatusByUnor', compact("data", "DataUnor"));
    }

    public function reportRekapTL()
    {
        $queryExtra = "";
        if((int) session('user')->user_level === 5)
        {
            $satker = Satker::where("id", session('user')->id_satker)->first();
            $queryExtra =" WHERE ptl_dump.`kode_satker_baru`='".$satker->kode."'";
        }
        else if((int) session('user')->user_level === 2)
        {
            $unor = Unor::where("id", session('user')->id_unor)->first();
            $queryExtra =" WHERE ptl_dump.`unit_organisasi`='".$unor->singkatan."'";
        }
        else if((int) session('user')->user_level === 3)
        {
            $unor = Unor::where("id", session('user')->id_uki)->first();
            $queryExtra =" WHERE ptl_dump.`unit_organisasi`='".$unor->singkatan."'";
        }

        $sqlStmt = "SELECT 
                `ptl_dump`.`nomor_lhp`,
                `ptl_dump`.`judul_matriks`,
                `ptl_dump`.`jenis_temuan`,
                `ptl_dump`.`judul_temuan_besar`,
                `ptl_dump`.`rekomendasi_temuan_besar`,
                `ptl_dump`.`no_reff_idt`,
                `ptl_dump`.`unit_organisasi`,
                `ptl_dump`.`satker_baru`,
                `ptl_dump`.`jenis_lhp`,
                `ptl_dump`.`tahun_lhp_ips`,
                `ptl_dump`.`kode_satker_baru`,
                `ptl_level_4`.`tanggal_validasi_uki`,
                `ptl_level_4`.`status_uki`,
                `ptl_level_4`.`tanggal_verifikasi_itjen`,
                `ptl_level_4`.`status_itjen`,
                `ptl_dump`.`uraian_verifkasi`,
                `ptl_dump`.`uraian_tl_bpk`,
                `ptl_level_4`.`catatan_uki`,
                `ptl_level_4`.`catatan_itjen`
                FROM `ptl_dump`
                JOIN `ptl_level_0` on `ptl_level_0`.`nomor_lhp`=`ptl_dump`.`nomor_lhp`
                JOIN `ptl_level_4` on `ptl_level_4`.`id_lhp`=`ptl_level_0`.`id`
                $queryExtra
                GROUP BY `ptl_dump`.`no_reff_idt`";

        $data = DB::select(DB::raw($sqlStmt));
        return view('reports.reportStatusTL', compact("data"));
    }

    public function reportIrisan()
    {
        $unor = array("BPIW", "DJPI", "DJSDA");
        $query1 = QueryIrisanService::createQuery("=1", $unor, '2025');
        $query2 = QueryIrisanService::createQuery(">1", $unor, '2025');

        
        echo "<pre>";
        echo $query1;
        echo " UNION ";
        echo $query2;
        echo "</pre>";
    }


}
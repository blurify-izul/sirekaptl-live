<?php

namespace App\Entity;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\Console\Output\Output;

class Level4 extends Model
{
    protected $table = 'ptl_level_4';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    public function lhp(){
        return $this->belongsTo("App\Entity\Level0", "id_lhp");
    }

    public function rekomendasi_satker(){
        return $this->belongsTo("App\Entity\Level3", "id_rekom_satker");
    }

    public function satker(){
        return $this->belongsTo("App\Entity\Satker", "id_satker");
    }
    
    public function status_siptl(){
        return $this->belongsTo("App\Entity\StatusTL", "id_status_siptl");
    }

    public function status_unor(){
        return $this->belongsTo("App\Entity\StatusTL", "id_status_unor");
    }
    
    public function bank(){
        return $this->belongsTo("App\Entity\Bank", "id_bank_setoran");
    }

    public static function getNomorUrut($idRekomSatker)
    {
        $sqlStmt = "SELECT MAX(`no_urut`) as lastNum FROM ptl_level_4 WHERE `id_rekom_satker`='".$idRekomSatker."'";
        $data = DB::select(DB::raw($sqlStmt))[0];
        $noUrut = (int) $data->lastNum + 1;
        return $noUrut;
    }

    protected function setKeysForSaveQuery($query)
    {
        $query
            ->where('id', '=', $this->getAttribute('id'))
            ->where('id_rekom_satker', '=', $this->getAttribute('id_rekom_satker'))
            ->where('id_lhp', '=', $this->getAttribute('id_lhp'))
            ->where('no_urut', '=', $this->getAttribute('no_urut'));
        return $query;
    }    

    public static function flowStatus($id)
    {
        $infoTL = "ss";
        $catatan = "";
        $disabled = "";
        $cssClass = "";

        $data = Level4::where("id", $id)->first();
       
        switch ((int) $data->workflow_status) {
            case 1:
                $disabled = "disabled";
                $infoTL = "TL tersebut sudah memasuki tahapan validasi UNOR/UKI, anda tidak dapat melakukan update!!";
                $cssClass = "alert-warning";
            break;
            case 2:
                $disabled = "disabled";
                $infoTL = "TL tersebut sudah melewati tahapan validasi UKI (memadai) dan dilanjutkan verifikasi ITJEN, anda tidak dapat melakukan update!!";
                $cssClass = "alert-success";
            break;
            case 3:
                $disabled = "";
                $infoTL = "TL tersebut dikembalikan oleh UNOR/UKI dengan catatan sebagai berikut:";
                $catatan = $data->catatan_uki;
                $cssClass = "alert-danger";
            break;
            case 4:
                $disabled = "disabled";
                $infoTL = "TL tersebut sudah memasuki tahapan verifikasi ITJEN, anda tidak dapat melakukan update!!";
                $cssClass = "alert-warning";
            break;
            case 5:
                $disabled = "disabled";
                $infoTL = "TL tersebut sudah melewati verifikasi ITJEN (memadai) dan dilanjutkan proses status SIPTL, anda tidak dapat melakukan update!!";
                $cssClass = "alert-success";
            break;
            case 6:
                $disabled = "";
                $infoTL = "TL tersebut dikembalikan oleh IJEN dengan catatan sebagai berikut:";
                $catatan = $data->catatan_itjen;
                $cssClass = "alert-danger";
            break;
            case 7:
                $disabled = "";
                $infoTL = "TL tersebut sudah melewati update UNOR dengan status Belum Sesuai (BS) catatan sebagai berikut:";
                $catatan = $data->catatan_unor;
                $cssClass = "alert-danger";
            break;
            case 8:
                $disabled = "";
                $infoTL = "TL tersebut sudah melewati update UNOR dengan status Belum Tidak Lanjut (BT) catatan sebagai berikut:";
                $catatan = $data->catatan_unor;
                $cssClass = "alert-danger";
            break;
            case 9:
                $disabled = "disabled";
                $infoTL = "TL tersebut sudah melewati update UNOR dengan status Tidak Dapat Ditindaklanjuti (TPTD) catatan sebagai berikut:";
                $catatan = $data->catatan_unor;
                $cssClass = "alert-danger";
            break;
            case 10:
                $disabled = "disabled";
                $infoTL = "TL tersebut sudah melewati update UNOR dengan status Sudah Sesuai (SS) anda tidak dapat melakukan update!!";
                $cssClass = "alert-success";
            break;  
            case 11:
                $disabled = "";
                $infoTL = "TL tersebut sudah melewati update SIPTL dengan status Belum Sesuai (BS) catatan sebagai berikut:";
                $catatan = $data->catatan_siptl;
                $cssClass = "alert-danger";
            break;
            case 12:
                $disabled = "";
                $infoTL = "TL tersebut sudah melewati update SIPTL dengan status Belum Tidak Lanjut (BT) catatan sebagai berikut:";
                $catatan = $data->catatan_siptl;
                $cssClass = "alert-danger";
            break;
            case 13:
                $disabled = "disabled";
                $infoTL = "TL tersebut sudah melewati update SIPTL dengan status Tidak Dapat Ditindaklanjuti (TPTD) catatan sebagai berikut:";
                $catatan = $data->catatan_siptl;
                $cssClass = "alert-danger";
            break;
            case 14:
                $disabled = "disabled";
                $infoTL = "TL tersebut sudah melewati update SIPTL dengan status Sudah Sesuai (SS) anda tidak dapat melakukan update!!";
                $cssClass = "alert-success";
            break;  
            case 15:
                $disabled = "";
                $infoTL = "TL Sudah menjadi TL Reguler";
                $cssClass = "alert-warning";
            break;
        }
        
        $output = array("infoTL" => $infoTL, "catatan" => $catatan, "disabled" => $disabled, "cssClass" => $cssClass);
        return (object) $output;
    }

    public static function getNilaiKerugian($idRekomendasi, $idSatker, $idRekomSatker)
    {
        $sqlRekomendasi = "SELECT
                sum(`ptl_level_3`.`nilai_rekomendasi_idr`) as nilai_rekomendasi_idr,
                SUM(`ptl_level_3`.`nilai_rekomendasi_usd`) AS nilai_rekomendasi_usd,
                SUM(`ptl_level_3`.`nilai_rekomendasi_eu`) AS nilai_rekomendasi_eu,
                SUM(`ptl_level_3`.`nilai_rekomendasi_krw`) AS nilai_rekomendasi_krw
                from `ptl_level_3`
                where `ptl_level_3`.`id_rekomendasi`='".$idRekomendasi."'
                and `ptl_level_3`.`id_satker`='".$idSatker."'";
        $dRek = DB::select(DB::raw($sqlRekomendasi))[0];

        $sqlProses = "SELECT
                CASE `ptl_level_4`.`workflow_status`
                    WHEN 1 THEN IFNULL(SUM(`ptl_level_4_setoran`.`nilai_tl_idr`), 0)
                    WHEN 2 THEN IFNULL(SUM(`ptl_level_4_setoran`.`nilai_uki_idr`), 0)	
                    WHEN 5 THEN IFNULL(SUM(`ptl_level_4_setoran`.`nilai_itjen_idr`), 0)   
                END
                AS nilai_proses_idr,
                CASE `ptl_level_4`.`workflow_status`
                    WHEN 1 THEN IFNULL(SUM(`ptl_level_4_setoran`.`nilai_tl_usd`), 0)
                    WHEN 2 THEN IFNULL(SUM(`ptl_level_4_setoran`.`nilai_uki_usd`), 0)   
                END
                AS nilai_proses_usd,
                CASE `ptl_level_4`.`workflow_status`
                    WHEN 1 THEN IFNULL(SUM(`ptl_level_4_setoran`.`nilai_tl_eu`), 0)
                    WHEN 2 THEN IFNULL(SUM(`ptl_level_4_setoran`.`nilai_uki_eu`), 0)   
                END
                AS nilai_proses_eu
                from `ptl_level_4_setoran` 
                join `ptl_level_4` on `ptl_level_4`.`id`=`ptl_level_4_setoran`.`id_ptl`
                where `ptl_level_4`.`id_rekom_satker`='".$idRekomSatker."'";
        $dProses = DB::select(DB::raw($sqlProses))[0];

        $sqlSIPTL = "SELECT
                    ifnull(sum(`ptl_level_4_setoran`.`nilai_unor_idr`), 0) as nilai_siptl_idr,
                    ifnull(sum(`ptl_level_4_setoran`.`nilai_unor_usd`), 0) as nilai_siptl_usd,
                    ifnull(sum(`ptl_level_4_setoran`.`nilai_unor_eu`), 0) as nilai_siptl_eu
                    from `ptl_level_4_setoran` 
                    join `ptl_level_4` on `ptl_level_4`.`id`=`ptl_level_4_setoran`.`id_ptl`
                    where `ptl_level_4`.`id_rekom_satker`='".$idRekomSatker."' and `ptl_level_4`.`workflow_status`>=10 and `ptl_level_4`.`workflow_status`<14";
        $dSIPTL = DB::select(DB::raw($sqlSIPTL))[0];

        $sqlSS = "SELECT
                IFNULL(SUM(`ptl_level_4`.`nilai_ss_idr`), 0) AS nilai_ss_idr,
                IFNULL(SUM(`ptl_level_4`.`nilai_ss_usd`), 0) AS nilai_ss_usd,
                IFNULL(SUM(`ptl_level_4`.`nilai_ss_eu`), 0) AS nilai_ss_eu
                FROM `ptl_level_4`
                where `ptl_level_4`.`id_rekom_satker`='".$idRekomSatker."'";
                
        $dSS = DB::select(DB::raw($sqlSS))[0];


        $sqlTL = "SELECT
                IFNULL(SUM(`ptl_level_4_setoran`.`nilai_tl_idr`), 0) AS nilai_tl_idr,
                IFNULL(SUM(`ptl_level_4_setoran`.`nilai_tl_usd`), 0) AS nilai_tl_usd,
                IFNULL(SUM(`ptl_level_4_setoran`.`nilai_tl_eu`), 0) AS nilai_tl_eu,
                IFNULL(SUM(`ptl_level_4_setoran`.`nilai_tl_krw`), 0) AS nilai_tl_krw
                from `ptl_level_4_setoran` 
                join `ptl_level_4` on `ptl_level_4`.`id`=`ptl_level_4_setoran`.`id_ptl`
                where `ptl_level_4`.`id_rekom_satker`='".$idRekomSatker."'";
    
        $dTL = DB::select(DB::raw($sqlTL))[0];

       
        $output = (object) array_merge((array) $dRek, (array) $dProses, (array) $dSIPTL, (array) $dSS, (array) $dTL);
        //dd($output);
        return $output;
    }

    public static function getUnorRule($posisi, $satkerValue, $ukiValue, $itjenValue, $siptlValue)
    {
        $output = 0;
        switch ($posisi)
        {
            case "satker":
                if(((int) $satkerValue > 0 || (int) $ukiValue > 0 || (int) $itjenValue > 0))
                {
                    $output = $satkerValue;
                }                
                else{
                    $output = 0;
                }
            break;

            case "uki":
                if((int) $ukiValue > 0 && (int) $itjenValue <= 0 && (int) $siptlValue <= 0 && (int) $satkerValue > 0)
                {
                    $output = $ukiValue;
                }
                else{
                    $output = 0;
                }
            break;            

            case "itjen":
                if((int) $ukiValue <= 0 && (int) $itjenValue > 0 && (int) $siptlValue <= 0 && (int) $satkerValue > 0)
                {
                    $output = $itjenValue;
                }
                else{
                    $output = 0;
                }
            break;                        

            case "siptl":
                if((int) $siptlValue > 0)
                {
                    $output = $siptlValue;
                }
                elseif((int) $siptlValue > 0)
                {
                    $output = $siptlValue;
                }
                else{
                    $output = 0;
                }
            break;
        }

        return $output;

    }

    /*
    public static function getUnorRule($posisi, $satkerValue, $ukiValue, $itjenValue, $siptlValue)
    {
        $output = 0;
        switch ($posisi)
        {
            case "satker":
                if((int) $satkerValue > 0 && (int) $ukiValue > 0 && (int) $itjenValue > 0)
                {
                    $output = $satkerValue;
                }
                elseif((int) $satkerValue > 0 && (int) $ukiValue > 0)
                {
                    $output = $satkerValue;  
                }
                elseif((int) $satkerValue > 0 && (int) $itjenValue > 0)
                {
                    $output = $satkerValue;  
                }
                elseif((int) $ukiValue > 0 && (int) $itjenValue > 0)
                {
                    $output = $satkerValue;  
                }
                elseif((int) $satkerValue > 0)
                {
                    $output = $satkerValue;  
                }
                else{
                    $output = 0;
                }
            break;

            case "uki":
                if((int) $ukiValue > 0)
                {
                    $output = $ukiValue;
                }
                else{
                    $output = 0;
                }
            break;            

            case "itjen":
                if((int) $itjenValue > 0)
                {
                    $output = $itjenValue;
                }
                else{
                    $output = 0;
                }
            break;                        

            case "siptl":
                if((int) $satkerValue > 0 && (int) $ukiValue > 0 && (int) $itjenValue > 0 && (int) $siptlValue > 0)
                {
                    $output = $siptlValue;
                }
                elseif((int) $siptlValue > 0)
                {
                    $output = $siptlValue;
                }
                else{
                    $output = 0;
                }
            break;
        }

        return $output;

    }
    */

    public static function reportRekapStatus($tahunDari = null, $tahunHingga = null)
    {
        $queryExtra = "WHERE 1=1";
        $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
        $joinExtra = "unit_organisasi=total.unit_organisasi";
        $groupExtra = ", unit_organisasi";       
        $leftJoin = "LEFT JOIN unor as unor_table on unor_table.singkatan=total.unit_organisasi";
        $groupByLuar = "`unit_organisasi`";

        if((int) session('user')->user_level === 5)
        {
            $satker = Satker::where("id", session('user')->id_satker)->first();
            $queryExtra ="WHERE kode_satker_baru='".$satker->kode."'";
            $fieldExtra = "`ptl_dump`.`kode_satker_baru`, ";
            $joinExtra = "kode_satker_baru=total.kode_satker_baru";
            $groupExtra = ", kode_satker_baru";
            $leftJoin = "LEFT JOIN satker as satker_table on satker_table.kode=total.kode_satker_baru LEFT JOIN unor as unor_table on unor_table.id=satker_table.id_unor";
            $groupByLuar = "`kode_satker_baru`"; 
        }
        else if((int) session('user')->user_level === 2)
        {
            $unor = Unor::where("id", session('user')->id_unor)->first();
            $queryExtra ="WHERE unit_organisasi='".$unor->singkatan."'";
            $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
            $joinExtra = "unit_organisasi=total.unit_organisasi";
            $groupExtra = ", unit_organisasi";
            $leftJoin = "LEFT JOIN unor as unor_table on unor_table.singkatan=total.unit_organisasi";
            $groupByLuar = "`unit_organisasi`";

        }
        else if((int) session('user')->user_level === 3)
        {
            $unor = Unor::where("id", session('user')->id_uki)->first();
            $queryExtra ="WHERE unit_organisasi='".$unor->singkatan."'";
            $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
            $joinExtra = "unit_organisasi=total.unit_organisasi";
            $groupExtra = ", unit_organisasi";
            $leftJoin = "LEFT JOIN unor as unor_table on unor_table.singkatan=total.unit_organisasi";
            $groupByLuar = "`unit_organisasi`";

        }

        $sqlTahun = "";
        $sqlTahun2 = "";
        if(!empty($tahunDari) && !empty($tahunHingga))
        {
            $sqlTahun = "WHERE `ptl_dump`.`tahun_lhp_ips`>='".$tahunDari."' AND `ptl_dump`.`tahun_lhp_ips`<='".$tahunHingga."'";
            $sqlTahun2 = "AND `ptl_dump`.`tahun_lhp_ips`>='".$tahunDari."' AND `ptl_dump`.`tahun_lhp_ips`<='".$tahunHingga."'";
        }
        
        $CaseQuery = "
            SELECT 
            $fieldExtra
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
            group by `no_reff_idt` $groupExtra
        ";

        $sqlStmt = "SELECT 
                        unor_table.id as ID_UNOR,
                        total.$groupByLuar as UNOR,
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
                            SELECT $groupByLuar, COUNT(DISTINCT no_reff_idt)  as jumlah from `ptl_dump`
                            $queryExtra
                            $sqlTahun2
                            GROUP BY $groupByLuar
                        ) as total

                        LEFT JOIN(
                        
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah  FROM (
                                $CaseQuery  
                            ) as a where a.status_unor='SS' group by a.$groupByLuar
                        
                        ) as ss on ss.$joinExtra
                        LEFT JOIN (
                        
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery 
                            ) as a where a.status_unor='TPTD' group by a.$groupByLuar
                        
                        ) as tptd on tptd.$joinExtra
                        LEFT JOIN (
                        
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                               $CaseQuery 
                            ) as a where a.status_unor='BS' group by a.$groupByLuar
                                                    
                        ) AS bs ON bs.$joinExtra
                        LEFT JOIN (
                        
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses Satker/ SetUnor' 
                            group by a.$groupByLuar
                        
                        ) AS bs_satker ON bs_satker.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses UKI' 
                            group by a.$groupByLuar
                        
                        ) AS bs_uki ON bs_uki.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses ITJEN' 
                            group by a.$groupByLuar
                        
                        ) AS bs_itjen ON bs_itjen.$joinExtra
                        LEFT JOIN (
                            
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses SiPTL' 
                            group by a.$groupByLuar
                        
                        ) AS bs_siptl ON bs_siptl.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' group by a.$groupByLuar
                        
                        ) AS bt ON bt.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses Satker/ SetUnor' 
                            group by a.$groupByLuar
                        
                        ) AS bt_satker ON bt_satker.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses UKI' 
                            group by a.$groupByLuar
                            
                        ) AS bt_uki ON bt_uki.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses ITJEN' 
                            group by a.$groupByLuar
                        
                        ) AS bt_itjen ON bt_itjen.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses SiPTL' 
                            group by a.$groupByLuar
	
                        ) AS bt_siptl ON bt_siptl.$joinExtra
                        
                        $leftJoin
                        WHERE unor_table.is_active=1 
                        ORDER BY unor_table.order_number ASC";
        
        $data = DB::select(DB::raw($sqlStmt));

        return $data;

    }

    /*
    public static function reportRekapStatusNilai($tahunDari = null, $tahunHingga = null)
    {
        $queryExtra = "WHERE 1=1";
        $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
        $joinExtra = "unit_organisasi=total.unit_organisasi";
        $groupExtra = ", unit_organisasi";       
        $leftJoin = "LEFT JOIN unor as unor_table on unor_table.singkatan=total.unit_organisasi";
        $groupByLuar = "`unit_organisasi`";

        if((int) session('user')->user_level === 5)
        {
            $satker = Satker::where("id", session('user')->id_satker)->first();
            $queryExtra ="WHERE kode_satker_baru='".$satker->kode."'";
            $fieldExtra = "`ptl_dump`.`kode_satker_baru`, ";
            $joinExtra = "kode_satker_baru=total.kode_satker_baru";
            $groupExtra = ", kode_satker_baru";
            $leftJoin = "LEFT JOIN satker as satker_table on satker_table.kode=total.kode_satker_baru LEFT JOIN unor as unor_table on unor_table.id=satker_table.id_unor";
            $groupByLuar = "`kode_satker_baru`"; 
        }
        else if((int) session('user')->user_level === 2)
        {
            $unor = Unor::where("id", session('user')->id_unor)->first();
            $queryExtra ="WHERE unit_organisasi='".$unor->singkatan."'";
            $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
            $joinExtra = "unit_organisasi=total.unit_organisasi";
            $groupExtra = ", unit_organisasi";
            $leftJoin = "LEFT JOIN unor as unor_table on unor_table.singkatan=total.unit_organisasi";
            $groupByLuar = "`unit_organisasi`";

        }
        else if((int) session('user')->user_level === 3)
        {
            $unor = Unor::where("id", session('user')->id_uki)->first();
            $queryExtra ="WHERE unit_organisasi='".$unor->singkatan."'";
            $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
            $joinExtra = "unit_organisasi=total.unit_organisasi";
            $groupExtra = ", unit_organisasi";
            $leftJoin = "LEFT JOIN unor as unor_table on unor_table.singkatan=total.unit_organisasi";
            $groupByLuar = "`unit_organisasi`";

        }

        $sqlTahun = "";
        $sqlTahun2 = "";
        if(!empty($tahunDari) && !empty($tahunHingga))
        {
            $sqlTahun = "WHERE `ptl_dump`.`tahun_lhp_ips`>='".$tahunDari."' AND `ptl_dump`.`tahun_lhp_ips`<='".$tahunHingga."'";
            $sqlTahun2 = "AND `ptl_dump`.`tahun_lhp_ips`>='".$tahunDari."' AND `ptl_dump`.`tahun_lhp_ips`<='".$tahunHingga."'";
        }
        
        $CaseQuery = "
            SELECT 
            $fieldExtra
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
            SUM(`nilai_rekomendasi_idr`) as jumlah
            from `ptl_dump`
            $sqlTahun
            group by `no_reff_idt` $groupExtra
        ";

        $sqlStmt = "SELECT 
                        unor_table.id as ID_UNOR,
                        total.$groupByLuar as UNOR,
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
                            SELECT $groupByLuar, 
                            SUM(nilai_rekomendasi_idr) as jumlah, 
                            SUM(nilai_rekomendasi_usd) as jumlah_usd,
                            SUM(nilai_rekomendasi_eu) as jumlah_eu,
                            SUM(nilai_rekomendasi_krw) as jumlah_krw
                            from `ptl_dump`
                            $queryExtra
                            $sqlTahun2
                            GROUP BY $groupByLuar
                        ) as total

                        LEFT JOIN(
                        
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah  FROM (
                                $CaseQuery  
                            ) as a where a.status_unor='SS' group by a.$groupByLuar
                        
                        ) as ss on ss.$joinExtra
                        LEFT JOIN (
                        
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery 
                            ) as a where a.status_unor='TPTD' group by a.$groupByLuar
                        
                        ) as tptd on tptd.$joinExtra
                        LEFT JOIN (
                        
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                               $CaseQuery 
                            ) as a where a.status_unor='BS' group by a.$groupByLuar
                                                    
                        ) AS bs ON bs.$joinExtra
                        LEFT JOIN (
                        
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses Satker/ SetUnor' 
                            group by a.$groupByLuar
                        
                        ) AS bs_satker ON bs_satker.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses UKI' 
                            group by a.$groupByLuar
                        
                        ) AS bs_uki ON bs_uki.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses ITJEN' 
                            group by a.$groupByLuar
                        
                        ) AS bs_itjen ON bs_itjen.$joinExtra
                        LEFT JOIN (
                            
                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses SiPTL' 
                            group by a.$groupByLuar
                        
                        ) AS bs_siptl ON bs_siptl.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' group by a.$groupByLuar
                        
                        ) AS bt ON bt.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses Satker/ SetUnor' 
                            group by a.$groupByLuar
                        
                        ) AS bt_satker ON bt_satker.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses UKI' 
                            group by a.$groupByLuar
                            
                        ) AS bt_uki ON bt_uki.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses ITJEN' 
                            group by a.$groupByLuar
                        
                        ) AS bt_itjen ON bt_itjen.$joinExtra
                        LEFT JOIN (

                            SELECT a.$groupByLuar, sum(a.jumlah) as jumlah from (
                                $CaseQuery
                            ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses SiPTL' 
                            group by a.$groupByLuar
	
                        ) AS bt_siptl ON bt_siptl.$joinExtra
                        
                        $leftJoin
                        WHERE unor_table.is_active=1 
                        ORDER BY unor_table.order_number ASC";
        
        $data = DB::select(DB::raw($sqlStmt));

        return $data;

    }
    */

    public static function reportRekapStatusNilai($tahunDari = null, $tahunHingga = null)
{
    $queryExtra = "WHERE 1=1";
    $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
    $joinExtra = "unit_organisasi=total.unit_organisasi";
    $groupExtra = ", unit_organisasi";
    $leftJoin = "LEFT JOIN unor as unor_table on unor_table.singkatan=total.unit_organisasi";
    $groupByLuar = "`unit_organisasi`";

    if((int) session('user')->user_level === 5)
    {
        $satker = Satker::where("id", session('user')->id_satker)->first();
        $queryExtra ="WHERE kode_satker_baru='".$satker->kode."'";
        $fieldExtra = "`ptl_dump`.`kode_satker_baru`, ";
        $joinExtra = "kode_satker_baru=total.kode_satker_baru";
        $groupExtra = ", kode_satker_baru";
        $leftJoin = "LEFT JOIN satker as satker_table on satker_table.kode=total.kode_satker_baru LEFT JOIN unor as unor_table on unor_table.id=satker_table.id_unor";
        $groupByLuar = "`kode_satker_baru`";
    }
    else if((int) session('user')->user_level === 2)
    {
        $unor = Unor::where("id", session('user')->id_unor)->first();
        $queryExtra ="WHERE unit_organisasi='".$unor->singkatan."'";
        $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
        $joinExtra = "unit_organisasi=total.unit_organisasi";
        $groupExtra = ", unit_organisasi";
        $leftJoin = "LEFT JOIN unor as unor_table on unor_table.singkatan=total.unit_organisasi";
        $groupByLuar = "`unit_organisasi`";
    }
    else if((int) session('user')->user_level === 3)
    {
        $unor = Unor::where("id", session('user')->id_uki)->first();
        $queryExtra ="WHERE unit_organisasi='".$unor->singkatan."'";
        $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
        $joinExtra = "unit_organisasi=total.unit_organisasi";
        $groupExtra = ", unit_organisasi";
        $leftJoin = "LEFT JOIN unor as unor_table on unor_table.singkatan=total.unit_organisasi";
        $groupByLuar = "`unit_organisasi`";
    }

    $sqlTahun = "";
    $sqlTahun2 = "";
    if(!empty($tahunDari) && !empty($tahunHingga))
    {
        $sqlTahun = "WHERE `ptl_dump`.`tahun_lhp_ips`>='".$tahunDari."' AND `ptl_dump`.`tahun_lhp_ips`<='".$tahunHingga."'";
        $sqlTahun2 = "AND `ptl_dump`.`tahun_lhp_ips`>='".$tahunDari."' AND `ptl_dump`.`tahun_lhp_ips`<='".$tahunHingga."'";
    }

    // SUM semua mata uang di query luar (dipakai di setiap LEFT JOIN)
    $sumAll = "sum(a.jumlah) as jumlah, 
               sum(a.jumlah_usd) as jumlah_usd, 
               sum(a.jumlah_eu) as jumlah_eu, 
               sum(a.jumlah_krw) as jumlah_krw";

    $CaseQuery = "
        SELECT 
        $fieldExtra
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
        SUM(`nilai_rekomendasi_idr`) as jumlah,
        SUM(`nilai_rekomendasi_usd`) as jumlah_usd,
        SUM(`nilai_rekomendasi_eu`) as jumlah_eu,
        SUM(`nilai_rekomendasi_krw`) as jumlah_krw
        from `ptl_dump`
        $sqlTahun
        group by `no_reff_idt` $groupExtra
    ";

    // Kolom SELECT paling luar: IDR (nama lama), lalu _USD, _EU, _KRW
    $suffix = ['jumlah' => '', 'jumlah_usd' => '_USD', 'jumlah_eu' => '_EU', 'jumlah_krw' => '_KRW'];

    $kolom = "unor_table.id as ID_UNOR,
              total.$groupByLuar as UNOR";
    foreach ($suffix as $f => $s) {
        $kolom .= ", total.$f as `TOTAL_REKOMENDASI$s`";
    }
    $aliasMap = [
        'ss'        => 'SS',
        'tptd'      => 'TPTD',
        'bs_satker' => 'BS_SATKER',
        'bs_uki'    => 'BS_UKI',
        'bs_itjen'  => 'BS_ITJEN',
        'bs_siptl'  => 'BS_SIPTL',
        'bs'        => 'BS',
        'bt_satker' => 'BT_SATKER',
        'bt_uki'    => 'BT_UKI',
        'bt_itjen'  => 'BT_ITJEN',
        'bt_siptl'  => 'BT_SIPTL',
        'bt'        => 'BT',
    ];
    foreach ($aliasMap as $alias => $nama) {
        foreach ($suffix as $f => $s) {
            $kolom .= ", IFNULL($alias.$f,0) AS `$nama$s`";
        }
    }

    $sqlStmt = "SELECT 
                    $kolom
                    from (
                        SELECT $groupByLuar, 
                        SUM(nilai_rekomendasi_idr) as jumlah, 
                        SUM(nilai_rekomendasi_usd) as jumlah_usd,
                        SUM(nilai_rekomendasi_eu) as jumlah_eu,
                        SUM(nilai_rekomendasi_krw) as jumlah_krw
                        from `ptl_dump`
                        $queryExtra
                        $sqlTahun2
                        GROUP BY $groupByLuar
                    ) as total

                    LEFT JOIN(
                    
                        SELECT a.$groupByLuar, $sumAll FROM (
                            $CaseQuery  
                        ) as a where a.status_unor='SS' group by a.$groupByLuar
                    
                    ) as ss on ss.$joinExtra
                    LEFT JOIN (
                    
                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery 
                        ) as a where a.status_unor='TPTD' group by a.$groupByLuar
                    
                    ) as tptd on tptd.$joinExtra
                    LEFT JOIN (
                    
                        SELECT a.$groupByLuar, $sumAll from (
                           $CaseQuery 
                        ) as a where a.status_unor='BS' group by a.$groupByLuar
                                                
                    ) AS bs ON bs.$joinExtra
                    LEFT JOIN (
                    
                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery
                        ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses Satker/ SetUnor' 
                        group by a.$groupByLuar
                    
                    ) AS bs_satker ON bs_satker.$joinExtra
                    LEFT JOIN (

                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery
                        ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses UKI' 
                        group by a.$groupByLuar
                    
                    ) AS bs_uki ON bs_uki.$joinExtra
                    LEFT JOIN (

                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery
                        ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses ITJEN' 
                        group by a.$groupByLuar
                    
                    ) AS bs_itjen ON bs_itjen.$joinExtra
                    LEFT JOIN (
                        
                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery
                        ) as a where a.status_unor='BS' and a.`status_posisi_dokumen`='Diproses SiPTL' 
                        group by a.$groupByLuar
                    
                    ) AS bs_siptl ON bs_siptl.$joinExtra
                    LEFT JOIN (

                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery
                        ) as a where a.status_unor='BT' group by a.$groupByLuar
                    
                    ) AS bt ON bt.$joinExtra
                    LEFT JOIN (

                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery
                        ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses Satker/ SetUnor' 
                        group by a.$groupByLuar
                    
                    ) AS bt_satker ON bt_satker.$joinExtra
                    LEFT JOIN (

                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery
                        ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses UKI' 
                        group by a.$groupByLuar
                        
                    ) AS bt_uki ON bt_uki.$joinExtra
                    LEFT JOIN (

                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery
                        ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses ITJEN' 
                        group by a.$groupByLuar
                    
                    ) AS bt_itjen ON bt_itjen.$joinExtra
                    LEFT JOIN (

                        SELECT a.$groupByLuar, $sumAll from (
                            $CaseQuery
                        ) as a where a.status_unor='BT' and a.`status_posisi_dokumen`='Diproses SiPTL' 
                        group by a.$groupByLuar

                    ) AS bt_siptl ON bt_siptl.$joinExtra
                    
                    $leftJoin
                    WHERE unor_table.is_active=1 
                    ORDER BY unor_table.order_number ASC";

    $data = DB::select(DB::raw($sqlStmt));

    return $data;
}



    public static function reportRekapPerTahun()
    {

        $queryExtra = "";
        $fieldExtra = "";
        $joinExtra = "tahun=total.tahun";
        $groupExtra = "";

        if((int) session('user')->user_level === 5)
        {
            $satker = Satker::where("id", session('user')->id_satker)->first();
            $queryExtra =" AND `ptl_dump`.`kode_satker_baru`='".$satker->kode."'";
            $fieldExtra = "`ptl_dump`.`kode_satker_baru`, ";
            $joinExtra = "kode_satker_baru=total.kode_satker_baru";
            $groupExtra = ", kode_satker_baru";

        }
        else if((int) session('user')->user_level === 2)
        {
            $unor = Unor::where("id", session('user')->id_unor)->first();
            $queryExtra =" AND `ptl_dump`.`unit_organisasi`='".$unor->singkatan."'";
            $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
            $joinExtra = "unit_organisasi=total.unit_organisasi";
            $groupExtra = ", unit_organisasi";
        }
        else if((int) session('user')->user_level === 3)
        {
            $unor = Unor::where("id", session('user')->id_uki)->first();
            $queryExtra =" AND `ptl_dump`.`unit_organisasi`='".$unor->singkatan."'";
            $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
            $joinExtra = "unit_organisasi=total.unit_organisasi";
            $groupExtra = ", unit_organisasi";
        }

        $CaseQuery = "
            SELECT 
            $fieldExtra `tahun_lhp_ips`,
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
            group by `no_reff_idt`, `tahun_lhp_ips` $groupExtra
        ";

        $sqlStmt = "SELECT 
                    total.tahun, 
                    IFNULL(total.total_lhp,0) as total_lhp, 
                    IFNULL(total.total_rekomendasi,0) as total_rekomendasi, 
                    IFNULL(ss.total,0) as total_ss,
                    (IFNULL(ss.total,0) / IFNULL(total.total_rekomendasi,0)) * 100 as persen_ss,
                    IFNULL(tptd.total,0) as total_tptd,
                    IFNULL(ss.total,0) + IFNULL(tptd.total,0) as total_selesai,
                    ((IFNULL(ss.total,0) + IFNULL(tptd.total,0)) / IFNULL(total.total_rekomendasi,0)) * 100 AS persen_selesai,


                    (IFNULL(tptd.total,0) / IFNULL(total.total_rekomendasi,0)) * 100 as persen_tptd, 
                    IFNULL(bs.total,0) as total_bs,
                    (IFNULL(bs.total,0) / IFNULL(total.total_rekomendasi,0)) * 100 as persen_bs,
                    IFNULL(bt.total,0) as total_bt,
                    (IFNULL(bt.total,0) / IFNULL(total.total_rekomendasi,0)) * 100 AS persen_bt,
                    IFNULL(bs.total,0) + IFNULL(bt.total,0) as total_belum_selesai,
                    ((IFNULL(bs.total,0) + IFNULL(bt.total,0)) / IFNULL(total.total_rekomendasi,0)) * 100 AS persen_belum_selesai

                    FROM (

                        SELECT $fieldExtra `ptl_dump`.`tahun_lhp_ips` AS tahun, COUNT(DISTINCT `ptl_dump`.`no_reff_idt`) as total_rekomendasi,
                        COUNT(DISTINCT `ptl_dump`.`nomor_lhp`) as total_lhp 
                        FROM `ptl_dump` WHERE 1=1 $queryExtra
                        GROUP BY `ptl_dump`.`tahun_lhp_ips`

                    ) as total
                    LEFT JOIN (
                        
                        SELECT $fieldExtra `ptl_dump`.tahun_lhp_ips as tahun, sum(`ptl_dump`.jumlah) as total from (
                            $CaseQuery 
                        ) as `ptl_dump` where `ptl_dump`.status_unor='SS' $queryExtra
                        group by `ptl_dump`.`tahun_lhp_ips`

                    ) as ss on ss.tahun=total.tahun AND ss.$joinExtra
                    LEFT JOIN (
                        SELECT $fieldExtra `ptl_dump`.tahun_lhp_ips as tahun, sum(`ptl_dump`.jumlah) as total from (
                            $CaseQuery 
                        ) as `ptl_dump` where `ptl_dump`.status_unor='TPTD' $queryExtra
                        group by `ptl_dump`.`tahun_lhp_ips`

                    ) as tptd on tptd.tahun=total.tahun AND tptd.$joinExtra
                    LEFT JOIN (
                        SELECT $fieldExtra `ptl_dump`.tahun_lhp_ips as tahun, sum(`ptl_dump`.jumlah) as total from (
                            $CaseQuery 
                        ) as `ptl_dump` where `ptl_dump`.status_unor='BS' $queryExtra
                        group by `ptl_dump`.`tahun_lhp_ips`
                    ) as bs on bs.tahun=total.tahun AND bs.$joinExtra
                    LEFT JOIN
                    (
                        SELECT $fieldExtra `ptl_dump`.tahun_lhp_ips as tahun, sum(`ptl_dump`.jumlah) as total from (
                            $CaseQuery 
                        ) as `ptl_dump` where `ptl_dump`.status_unor='BT' $queryExtra
                        group by `ptl_dump`.`tahun_lhp_ips`
                    ) as bt on bt.tahun=total.tahun AND bt.$joinExtra ORDER BY total.tahun ASC";
                    
                    /*
                    echo "<pre>";
                    echo $sqlStmt;
                    echo "<pre>"; 
                    exit();
                    */
                            
        $data = DB::select(DB::raw($sqlStmt));
        return $data;
    }

     public static function reportRekapPerTahunNew()
    {

        $queryExtra = "";
        $fieldExtra = "";
        $joinExtra = "tahun=total.tahun";
        $groupExtra = "";

        if((int) session('user')->user_level === 5)
        {
            $satker = Satker::where("id", session('user')->id_satker)->first();
            $queryExtra =" AND `ptl_dump`.`kode_satker_baru`='".$satker->kode."'";
            $fieldExtra = "`ptl_dump`.`kode_satker_baru`, ";
            $joinExtra = "kode_satker_baru=total.kode_satker_baru";
            $groupExtra = ", kode_satker_baru";

        }
        else if((int) session('user')->user_level === 2)
        {
            $unor = Unor::where("id", session('user')->id_unor)->first();
            $queryExtra =" AND `ptl_dump`.`unit_organisasi`='".$unor->singkatan."'";
            $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
            $joinExtra = "unit_organisasi=total.unit_organisasi";
            $groupExtra = ", unit_organisasi";
        }
        else if((int) session('user')->user_level === 3)
        {
            $unor = Unor::where("id", session('user')->id_uki)->first();
            $queryExtra =" AND `ptl_dump`.`unit_organisasi`='".$unor->singkatan."'";
            $fieldExtra = "`ptl_dump`.`unit_organisasi`, ";
            $joinExtra = "unit_organisasi=total.unit_organisasi";
            $groupExtra = ", unit_organisasi";
        }

        $CaseQuery = "
            SELECT 
            $fieldExtra `tahun_lhp_ips`,
            ptl_dump.status_siptl,
            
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
            group by `no_reff_idt`, `tahun_lhp_ips` $groupExtra
        ";

        $sqlStmt = "SELECT 
                    total.tahun, 
                    IFNULL(total.total_lhp,0) as total_lhp, 
                    IFNULL(total.total_rekomendasi,0) as total_rekomendasi, 
                    IFNULL(ss.total,0) as total_ss,
                    (IFNULL(ss.total,0) / IFNULL(total.total_rekomendasi,0)) * 100 as persen_ss,
                    IFNULL(tptd.total,0) as total_tptd,
                    IFNULL(ss.total,0) + IFNULL(tptd.total,0) as total_selesai,
                    ((IFNULL(ss.total,0) + IFNULL(tptd.total,0)) / IFNULL(total.total_rekomendasi,0)) * 100 AS persen_selesai,


                    (IFNULL(tptd.total,0) / IFNULL(total.total_rekomendasi,0)) * 100 as persen_tptd, 
                    IFNULL(bs.total,0) as total_bs,
                    (IFNULL(bs.total,0) / IFNULL(total.total_rekomendasi,0)) * 100 as persen_bs,
                    IFNULL(bt.total,0) as total_bt,
                    (IFNULL(bt.total,0) / IFNULL(total.total_rekomendasi,0)) * 100 AS persen_bt,
                    IFNULL(bs.total,0) + IFNULL(bt.total,0) as total_belum_selesai,
                    ((IFNULL(bs.total,0) + IFNULL(bt.total,0)) / IFNULL(total.total_rekomendasi,0)) * 100 AS persen_belum_selesai

                    FROM (

                        SELECT $fieldExtra `ptl_dump`.`tahun_lhp_ips` AS tahun, COUNT(DISTINCT `ptl_dump`.`no_reff_idt`) as total_rekomendasi,
                        COUNT(DISTINCT `ptl_dump`.`nomor_lhp`) as total_lhp 
                        FROM `ptl_dump` WHERE 1=1 $queryExtra
                        GROUP BY `ptl_dump`.`tahun_lhp_ips`

                    ) as total
                    LEFT JOIN (
                        
                        SELECT $fieldExtra `ptl_dump`.tahun_lhp_ips as tahun, sum(`ptl_dump`.jumlah) as total from (
                            $CaseQuery 
                        ) as `ptl_dump` where `ptl_dump`.status_siptl='SS' $queryExtra
                        group by `ptl_dump`.`tahun_lhp_ips`

                    ) as ss on ss.tahun=total.tahun AND ss.$joinExtra
                    LEFT JOIN (
                        SELECT $fieldExtra `ptl_dump`.tahun_lhp_ips as tahun, sum(`ptl_dump`.jumlah) as total from (
                            $CaseQuery 
                        ) as `ptl_dump` where `ptl_dump`.status_siptl='TPTD' $queryExtra
                        group by `ptl_dump`.`tahun_lhp_ips`

                    ) as tptd on tptd.tahun=total.tahun AND tptd.$joinExtra
                    LEFT JOIN (
                        SELECT $fieldExtra `ptl_dump`.tahun_lhp_ips as tahun, sum(`ptl_dump`.jumlah) as total from (
                            $CaseQuery 
                        ) as `ptl_dump` where `ptl_dump`.status_siptl='BS' $queryExtra
                        group by `ptl_dump`.`tahun_lhp_ips`
                    ) as bs on bs.tahun=total.tahun AND bs.$joinExtra
                    LEFT JOIN
                    (
                        SELECT $fieldExtra `ptl_dump`.tahun_lhp_ips as tahun, sum(`ptl_dump`.jumlah) as total from (
                            $CaseQuery 
                        ) as `ptl_dump` where `ptl_dump`.status_siptl='BT' $queryExtra
                        group by `ptl_dump`.`tahun_lhp_ips`
                    ) as bt on bt.tahun=total.tahun AND bt.$joinExtra ORDER BY total.tahun ASC";
                    
                    /*
                    echo "<pre>";
                    echo $sqlStmt;
                    echo "<pre>"; 
                    exit();
                    */
                            
        $data = DB::select(DB::raw($sqlStmt));
        return $data;
    }

    public static function PRSatkerQuery($condition)
    {
        $satker = Satker::where("id", session('user')->id_satker)->first();
        $SqlStmt = "SELECT DISTINCT `ptl_level_3`.`id_rekomendasi`,  `ptl_level_3`.`no_reff_idt`, `ptl_level_3`.`nomor_lhp`, `jenis_lhp`.`nama` AS nama_jenis, 
            id_satker, `ptl_dump`.`status_posisi_dokumen`, `ptl_level_3`.`is_setoran`, `ptl_level_0`.`description`, 
            `ptl_level_2`.`rekomendasi`, `ptl_dump`.`tahun_lhp_ips`, SUM(`ptl_level_3`.`nilai_rekomendasi_idr`) AS nilai_rekomendasi_idr
            FROM `ptl_level_3`
            JOIN `ptl_level_0` ON `ptl_level_0`.`nomor_lhp`=`ptl_level_3`.`nomor_lhp`
            JOIN `ptl_level_2` ON `ptl_level_2`.`no_reff_idt`=`ptl_level_3`.`no_reff_idt` AND `ptl_level_2`.`id_lhp`=`ptl_level_0`.`id`
            JOIN `ptl_dump` ON `ptl_dump`.`no_reff_idt`=`ptl_level_3`.`no_reff_idt` AND `ptl_dump`.`nomor_lhp`=`ptl_level_3`.`nomor_lhp` AND `ptl_dump`.`kode_satker_baru`='".$satker->kode."'
            JOIN `jenis_lhp` ON `jenis_lhp`.`id`=`ptl_level_0`.`id_jenis_lhp`
            WHERE `ptl_level_3`.`id_satker`='".session('user')->id_satker."'";
        if(!empty($condition))
        {
            $SqlStmt.=" AND ".$condition; 
        }
        $SqlStmt.=" GROUP BY `ptl_level_3`.`no_reff_idt` ORDER BY `ptl_dump`.`tahun_lhp_ips` DESC"; 
        $output = DB::select(DB::raw($SqlStmt));
        
        return $output;
        
    }
    

 
}
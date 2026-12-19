<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class QueryIrisanService
{
    public static function createQuery($queryType = "=1", $unor, $tahunAwal, $tahunAkhir = null)
    {
        
        $jenisRekomendasi = 'Rekomendasi Tunggal';
        if($queryType === ">1")
        {
            $jenisRekomendasi = 'Rekomendasi Irisan';
        }

        $whereTahun = "AND `ptl_level_0`.`tahun`='".$tahunAwal."'";
        
        if(!empty($tahunAkhir))
        {
            $whereTahun = "AND `ptl_level_0`.`tahun`>='".$tahunAwal."' AND `ptl_level_0`.`tahun`<='".$tahunAkhir."'";
        }

        $fieldUnor = "";
        for($x = 0; $x < count($unor); $x++)
        {
            $fieldUnor.= "unor_selesai_".$unor[$x].".total_selesai_".$unor[$x].", unor_belum_selesai_".$unor[$x].".total_belum_selesai_".$unor[$x].", ";
        }

        $fieldUnor = substr($fieldUnor, 0, -2);

        $sqlStmt = "SELECT a.total_temuan, b.nama_rekomendasi, b.total_rekomendasi, c.kementerian_selesai, d.kementerian_belum_selesai, $fieldUnor FROM (

                        SELECT COUNT(a.total) AS total_temuan, 1 AS sambung FROM (
                            SELECT COUNT(`ptl_level_1`.id) AS total 
                            FROM  `ptl_level_0` JOIN `ptl_level_1` ON `ptl_level_1`.`id_lhp`=`ptl_level_0`.`id`
                            JOIN `ptl_level_2` ON `ptl_level_2`.`id_temuan`=`ptl_level_1`.`id`
                            JOIN `ptl_level_3` ON `ptl_level_3`.`id_rekomendasi`=`ptl_level_2`.`id`
                            JOIN `satker` ON `satker`.`id`=`ptl_level_3`.`id_satker` 
                            WHERE 1=1 $whereTahun
                            GROUP BY `ptl_level_1`.`id`
                        ) AS a 
                    ) AS a
                    JOIN (
                        SELECT '".$jenisRekomendasi."' AS nama_rekomendasi, COUNT(a.total) total_rekomendasi, 1 AS sambung FROM (
                            SELECT COUNT(`ptl_level_2`.`no_reff_idt`) AS total 
                            FROM  `ptl_level_0` JOIN `ptl_level_1` ON `ptl_level_1`.`id_lhp`=`ptl_level_0`.`id`
                            JOIN `ptl_level_2` ON `ptl_level_2`.`id_temuan`=`ptl_level_1`.`id`
                            JOIN `ptl_level_3` ON `ptl_level_3`.`id_rekomendasi`=`ptl_level_2`.`id`
                            JOIN `satker` ON `satker`.`id`=`ptl_level_3`.`id_satker` 
                            WHERE 1=1 $whereTahun 
                            GROUP BY `ptl_level_2`.`no_reff_idt`
                        ) AS a WHERE a.total".$queryType."
                    )
                    AS b ON b.sambung=a.sambung
                    JOIN (
                        SELECT COUNT(a.total) kementerian_selesai, 1 AS sambung FROM (
                            SELECT COUNT(`ptl_level_2`.`no_reff_idt`) AS total 
                            FROM  `ptl_level_0` JOIN `ptl_level_1` ON `ptl_level_1`.`id_lhp`=`ptl_level_0`.`id`
                            JOIN `ptl_level_2` ON `ptl_level_2`.`id_temuan`=`ptl_level_1`.`id`
                            JOIN `ptl_level_3` ON `ptl_level_3`.`id_rekomendasi`=`ptl_level_2`.`id`
                            JOIN `satker` ON `satker`.`id`=`ptl_level_3`.`id_satker` 
                            JOIN `ptl_dump` ON `ptl_dump`.`no_reff_idt`=`ptl_level_2`.`no_reff_idt`
                            WHERE 1=1 $whereTahun AND `ptl_dump`.`status_siptl`='SS' 
                            GROUP BY `ptl_level_2`.`no_reff_idt`
                        ) AS a WHERE a.total".$queryType."
                    )
                    AS c ON c.sambung=b.sambung
                    JOIN (
                        SELECT COUNT(a.total) AS kementerian_belum_selesai, 1 AS sambung FROM (
                            SELECT COUNT(`ptl_level_2`.`no_reff_idt`) AS total 
                            FROM  `ptl_level_0` JOIN `ptl_level_1` ON `ptl_level_1`.`id_lhp`=`ptl_level_0`.`id`
                            JOIN `ptl_level_2` ON `ptl_level_2`.`id_temuan`=`ptl_level_1`.`id`
                            JOIN `ptl_level_3` ON `ptl_level_3`.`id_rekomendasi`=`ptl_level_2`.`id`
                            JOIN `satker` ON `satker`.`id`=`ptl_level_3`.`id_satker` 
                            JOIN `ptl_dump` ON `ptl_dump`.`no_reff_idt`=`ptl_level_2`.`no_reff_idt`
                            WHERE 1=1 $whereTahun AND `ptl_dump`.`status_siptl`<>'SS'  
                            GROUP BY `ptl_level_2`.`no_reff_idt`
                        ) AS a WHERE a.total".$queryType."
                    )
                    AS d ON d.sambung=c.sambung";

        for($x = 0; $x < count($unor); $x++)
        {
            $sqlStmt.="
                JOIN (
                    SELECT COUNT(a.total) as total_selesai_".$unor[$x].", 1 as sambung FROM (
                        SELECT COUNT(`ptl_level_2`.`no_reff_idt`) AS total 
                        FROM  `ptl_level_0` JOIN `ptl_level_1` ON `ptl_level_1`.`id_lhp`=`ptl_level_0`.`id`
                        JOIN `ptl_level_2` ON `ptl_level_2`.`id_temuan`=`ptl_level_1`.`id`
                        JOIN `ptl_level_3` ON `ptl_level_3`.`id_rekomendasi`=`ptl_level_2`.`id`
                        JOIN `satker` ON `satker`.`id`=`ptl_level_3`.`id_satker` 
                        join `ptl_dump` on `ptl_dump`.`no_reff_idt`=`ptl_level_2`.`no_reff_idt`
                        WHERE 1=1 $whereTahun AND `ptl_dump`.`status_unor`='SS' and `satker`.`unor`='".$unor[$x]."'
                        GROUP BY `ptl_level_1`.`id`
                    ) AS a WHERE a.total".$queryType."
                ) as unor_selesai_".$unor[$x]." on unor_selesai_".$unor[$x].".sambung=d.sambung

                JOIN (
                    SELECT COUNT(a.total) AS total_belum_selesai_".$unor[$x].", 1 AS sambung FROM (
                        SELECT COUNT(`ptl_level_2`.`no_reff_idt`) AS total 
                        FROM  `ptl_level_0` JOIN `ptl_level_1` ON `ptl_level_1`.`id_lhp`=`ptl_level_0`.`id`
                        JOIN `ptl_level_2` ON `ptl_level_2`.`id_temuan`=`ptl_level_1`.`id`
                        JOIN `ptl_level_3` ON `ptl_level_3`.`id_rekomendasi`=`ptl_level_2`.`id`
                        JOIN `satker` ON `satker`.`id`=`ptl_level_3`.`id_satker` 
                        JOIN `ptl_dump` ON `ptl_dump`.`no_reff_idt`=`ptl_level_2`.`no_reff_idt`
                        WHERE 1=1 $whereTahun AND `ptl_dump`.`status_unor`<>'SS' AND `satker`.`unor`='".$unor[$x]."'
                        GROUP BY `ptl_level_1`.`id`
                    ) AS a WHERE a.total".$queryType."
                ) AS unor_belum_selesai_".$unor[$x]." ON unor_belum_selesai_".$unor[$x].".sambung=d.sambung
            ";
        }

        return $sqlStmt;
    }

}
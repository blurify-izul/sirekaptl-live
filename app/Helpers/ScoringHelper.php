<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use App\Entity\Survey;
use App\Entity\SurveyDetail;
use App\Entity\SurveySummary;
use App\Entity\MbrWilayah;

class ScoringHelper {
  
    public static function checkMBR($kode_jenis, $tahun, $kode_wilayah, $penghasilan)
    {
        try{
            $mbr = MbrWilayah::where("tahun", $tahun)->where("kode_jenis", $kode_jenis)->where("kode_wilayah", $kode_wilayah)->first();

            $tingkatMBR = "NONMBR";
            $tingkatKemiskinan = 0;

            if($penghasilan < $mbr->ik_50)
            {
                $tingkatMBR = "MISKIN";
                $tingkatKemiskinan = 4;
            }
            else if($penghasilan >= $mbr->ik_50 && $penghasilan < $mbr->ik_35)
            {
                $tingkatMBR = "MBR3";
                $tingkatKemiskinan = 3;
            }
            else if($penghasilan >= $mbr->ik_35 && $penghasilan < $mbr->ik_20)
            {
                $tingkatMBR = "MBR2";
                $tingkatKemiskinan = 2;
            }
            else if($penghasilan >= $mbr->ik_20 && $penghasilan < $mbr->median_expend_custom)
            {
                $tingkatMBR = "MBR1";
                $tingkatKemiskinan = 1;
            }
            
            return (object) ["mbr" => $tingkatMBR, "tingkat_kemiskinan" => $tingkatKemiskinan];
        }
        catch(\Exception $e)
        {
            dd("error di mbr");
            session()->flash("notif", ["type" => "error", "notification" => "Error menghitung MBR", "exception" => $e->getMessage()]);
        }        
    }

    public static function calculateSurvey($tahun, $properti_id)
    {
        try{
            SurveyDetail::where("properti_id", $properti_id)->where("tahun_anggaran", $tahun)->delete();
            $queryDetail = "INSERT INTO `survey_detail` (`kategori`, `kategori_name`, `kode_jenis`, `kode_parameter`, `tahun_anggaran`, `properti_id`, `pertanyaan`, `jawaban`, `ketidaklayakan`, `add_date`)

                SELECT  
                'A' AS kategori, 'Air Minum Layak' AS kategori_name, 'R5' AS kode_jenis, 'B26' AS kode_parameter, `survey`.`tahun_anggaran`, `survey`.`properti_id`, 'Sumber Air Minum' AS pertanyaan,
                `survey`.`sumber_air_utama` AS jawaban,
                `parameter_scoring`.`ketidaklayakan`, NOW() AS add_date
                FROM survey JOIN `parameter_scoring` ON `parameter_scoring`.`tahun_anggaran`=`survey`.`tahun_anggaran`
                AND `parameter_scoring`.`opsi`=survey.`sumber_air_utama`
                WHERE `parameter_scoring`.`kode_parameter`='B26' AND `survey`.`properti_id`='".$properti_id."' AND `survey`.`tahun_anggaran`='".$tahun."'
                
                UNION
                
                SELECT 
                'B' AS kategori, 'Sanitas Layak' AS kategori_name, 'R5' AS kode_jenis, 'B23' AS kode_parameter, `survey`.`tahun_anggaran`, survey.`properti_id`, 'Memiliki Fasilitas MCK' AS pertanyaan, 
                `survey`.`fasilitas_mck` AS jawaban,
                `parameter_scoring`.`ketidaklayakan`, NOW() AS add_date
                FROM `parameter_scoring` JOIN `survey`
                ON `parameter_scoring`.`tahun_anggaran`=`survey`.`tahun_anggaran`
                WHERE `parameter_scoring`.`kode_jenis`='R5' AND `parameter_scoring`.`kode_parameter`='B23'
                AND `parameter_scoring`.`opsi`=`survey`.`fasilitas_mck` AND `survey`.`properti_id`='".$properti_id."' AND `survey`.`tahun_anggaran`='".$tahun."'
                
                UNION
                
                SELECT 
                'B' AS kategori, 'Sanitas Layak' AS kategori_name, 'R5' AS kode_jenis, 'B24' AS kode_parameter, `survey`.`tahun_anggaran`, survey.`properti_id`, 'Jenis Kloset Yang Digunakan' AS pertanyaan, 
                `survey`.`jenis_kloset` AS jawaban,
                `parameter_scoring`.`ketidaklayakan`, NOW() AS add_date
                FROM `parameter_scoring` JOIN `survey`
                ON `parameter_scoring`.`tahun_anggaran`=`survey`.`tahun_anggaran`
                WHERE `parameter_scoring`.`kode_jenis`='R5' AND `parameter_scoring`.`kode_parameter`='B24'
                AND `parameter_scoring`.`opsi`=`survey`.`jenis_kloset` AND `survey`.`properti_id`='".$properti_id."' AND `survey`.`tahun_anggaran`='".$tahun."'
                
                UNION 
                
                SELECT 
                'B' AS kategori, 'Sanitas Layak' AS kategori_name, 'R5' AS kode_jenis, 'B25' AS kode_parameter, `survey`.`tahun_anggaran`, survey.`properti_id`, 'Tempat Pembuangan Tinja' AS pertanyaan, 
                `survey`.`tempat_pembuangan_tinja` AS jawaban,
                `parameter_scoring`.`ketidaklayakan`, NOW() AS add_date
                FROM `parameter_scoring` JOIN `survey`
                ON `parameter_scoring`.`tahun_anggaran`=`survey`.`tahun_anggaran`
                WHERE `parameter_scoring`.`kode_jenis`='R5' AND `parameter_scoring`.`kode_parameter`='B25'
                AND `parameter_scoring`.`opsi`=`survey`.`tempat_pembuangan_tinja` AND `survey`.`properti_id`='".$properti_id."' AND `survey`.`tahun_anggaran`='".$tahun."'
                
                
                UNION 
                
                SELECT 
                'B' AS kategori, 'Sanitas Layak' AS kategori_name, 'R5' AS kode_jenis, 'B27' AS kode_parameter, `survey`.`tahun_anggaran`, survey.`properti_id`, 'Jarak Pembuangan Tinja' AS pertanyaan, 
                `survey`.`jarak_limbah` AS jawaban,
                `parameter_scoring`.`ketidaklayakan`, NOW() AS add_date
                FROM `parameter_scoring` JOIN `survey`
                ON `parameter_scoring`.`tahun_anggaran`=`survey`.`tahun_anggaran`
                WHERE `parameter_scoring`.`kode_jenis`='R5' AND `parameter_scoring`.`kode_parameter`='B27'
                AND `parameter_scoring`.`opsi`=`survey`.`jarak_limbah` AND `survey`.`properti_id`='".$properti_id."' AND `survey`.`tahun_anggaran`='".$tahun."'
                
                UNION
                
                SELECT 
                'C' AS kategori, 'Lingkungan yang Memadai' AS kategori_name, 'R5' AS kode_jenis, 'B30' AS kode_parameter, `survey`.`tahun_anggaran`, `survey`.`properti_id`, 'Apakah Luas Rumah/penghuni dibawah 7.2 meter' AS pertanyaan, IF(`survey`.luas_bangunan_rumah/`survey`.jumlah_anggota < 7.2, 'Ya', 'Tidak') AS jawaban,
                IF(`survey`.luas_bangunan_rumah/`survey`.jumlah_anggota < 7.2, 1, 0) AS `ketidaklayakan`, NOW() AS add_date
                FROM survey  WHERE `survey`.`properti_id`='".$properti_id."'
                
                UNION
                
                SELECT 
                'C' AS kategori, 'Lingkungan yang Memadai' AS kategori_name, 'R5' AS kode_jenis, 'B28' AS kode_parameter, `survey`.`tahun_anggaran`, `survey`.`properti_id`, 'Lokasi Rumah' AS pertanyaan, survey.`lokasi_rumah` AS jawaban,
                `parameter_scoring`.`ketidaklayakan`, NOW() AS add_date
                FROM survey JOIN `parameter_scoring` ON `parameter_scoring`.`tahun_anggaran`=`survey`.`tahun_anggaran`
                AND `parameter_scoring`.`opsi`=survey.`lokasi_rumah`
                WHERE `parameter_scoring`.`kode_parameter`='B28' AND `survey`.`properti_id`='".$properti_id."' AND `survey`.`tahun_anggaran`='".$tahun."'
                
                UNION
                
                
                SELECT 
                'D' AS kategori, 'Ketahanan Rumah' AS kategori_name, 'R5' AS kode_jenis, 'B20' AS kode_parameter, `survey`.`tahun_anggaran`, `survey`.`properti_id`, 'Bahan Utama Atap Yang digunakan' AS pertanyaan,
                `survey`.`bahan_utama_atap` AS jawaban,
                `parameter_scoring`.`ketidaklayakan`, NOW() AS add_date
                FROM `parameter_scoring` JOIN `survey`
                ON `survey`.`tahun_anggaran`=`parameter_scoring`.`tahun_anggaran`
                WHERE `parameter_scoring`.`kode_jenis`='R5' AND `parameter_scoring`.`kode_parameter`='B20'
                AND `parameter_scoring`.`opsi`=`survey`.`bahan_utama_atap` AND `survey`.`properti_id`='".$properti_id."' AND `survey`.`tahun_anggaran`='".$tahun."'
                
                UNION
                
                SELECT 
                'D' AS kategori, 'Ketahanan Rumah' AS kategori_name, 'R5' AS kode_jenis, 'B21' AS kode_parameter, `survey`.`tahun_anggaran`, `survey`.`properti_id`, 'Bahan Utama Dinding Yang digunakan' AS pertanyaan,
                `survey`.`bahan_utama_dinding` AS jawaban,
                `parameter_scoring`.`ketidaklayakan`, NOW() AS add_date
                FROM `parameter_scoring` JOIN `survey`
                ON `parameter_scoring`.`tahun_anggaran`=`survey`.`tahun_anggaran`
                WHERE `parameter_scoring`.`kode_jenis`='R5' AND `parameter_scoring`.`kode_parameter`='B21'
                AND `parameter_scoring`.`opsi`=`survey`.`bahan_utama_dinding` AND `survey`.`properti_id`='".$properti_id."' AND `survey`.`tahun_anggaran`='".$tahun."'
                
                UNION 
                
                SELECT 
                'D' AS kategori, 'Ketahanan Rumah' AS kategori_name, 'R5' AS kode_jenis, 'B22' AS kode_parameter, `survey`.`tahun_anggaran`, `survey`.`properti_id`, 'Bahan Utama Lantai Yang digunakan' AS pertanyaan,
                `survey`.`bahan_utama_lantai` AS jawaban,
                `parameter_scoring`.`ketidaklayakan`, NOW() AS add_date
                FROM `parameter_scoring` JOIN `survey`
                ON `parameter_scoring`.`tahun_anggaran`=`survey`.`tahun_anggaran`
                WHERE `parameter_scoring`.`kode_jenis`='R5' AND `parameter_scoring`.`kode_parameter`='B22'
                AND `parameter_scoring`.`opsi`=`survey`.`bahan_utama_lantai` AND `survey`.`properti_id`='".$properti_id."' AND `survey`.`tahun_anggaran`='".$tahun."'";
        
            $execDetail =  DB::statement(DB::raw($queryDetail)); 

            SurveySummary::where("properti_id", $properti_id)->where("tahun_anggaran", $tahun)->delete();
            $querySummary = "INSERT INTO `survey_summary`
                            SELECT `tahun_anggaran`, `properti_id`, 'R5' AS `kode_jenis`, `kategori`, `kategori_name`, 
                            CASE `kategori`
                                WHEN 'A' THEN '15%'
                                WHEN 'B' THEN '15%'
                                WHEN 'C' THEN '35%'
                                WHEN 'D' THEN '35%'
                            END AS `persyaratan`,
                            CASE `kategori`
                                WHEN 'A' THEN IF(SUM(`ketidaklayakan`) = COUNT(*), 15, 0)
                                WHEN 'B' THEN IF(SUM(`ketidaklayakan`) = COUNT(*), 15, 0)
                                WHEN 'C' THEN IF(SUM(`ketidaklayakan`) = COUNT(*), 35, 0)
                                WHEN 'D' THEN IF(SUM(`ketidaklayakan`) = COUNT(*), 35, 0)
                            END AS total_prosen,
                            CASE `kategori`
                                WHEN 'A' THEN IF(SUM(`ketidaklayakan`) = COUNT(*), 1, 0)
                                WHEN 'B' THEN IF(SUM(`ketidaklayakan`) = COUNT(*), 1, 0)
                                WHEN 'C' THEN IF(SUM(`ketidaklayakan`) = COUNT(*), 1, 0)
                                WHEN 'D' THEN IF(SUM(`ketidaklayakan`) = COUNT(*), 1, 0)
                            END AS memenuhi_syarat,
                            NOW() AS `add_date`
                            FROM `survey_detail` WHERE `properti_id`='".$properti_id."' AND `tahun_anggaran`='".$tahun."'
                            GROUP BY `kategori`";
        
            $execSummary =  DB::statement(DB::raw($querySummary));
            
            $updateSyarat = false;
        
            if($execDetail && $execSummary)
            {
                $sqlUpdate = "UPDATE `survey` a
                JOIN(
                    SELECT `properti_id`, SUM(`total_prosen`) AS total FROM `survey_summary`
                    WHERE `properti_id`='".$properti_id."' AND `tahun_anggaran`='".$tahun."' GROUP BY `properti_id`
                ) b ON a.`properti_id`=b.properti_id
                SET a.`memenuhi`=IF(b.total <=35,'tidak','ya'),
                a.`total_score_persentase`=b.total
                WHERE a.`properti_id`='".$properti_id."' AND a.`tahun_anggaran`='".$tahun."'";
        
                $updateSyarat =  DB::statement(DB::raw($sqlUpdate)); 
            }
        
            return $updateSyarat;   
        }
        catch(\Exception $e)
        {
            session()->flash("notif", ["type" => "error", "notification" => "Error menghitung scoring", "exception" => $e->getMessage()]);
        }
             
    } 
}
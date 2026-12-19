<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Entity\Config;
use App\Entity\ClientId;
use Illuminate\Http\Request;

class GetDataController extends Controller
{
    static $tahun_anggaran = "2020";

    public function __construct(Request $request)
    {
        
        $config = Config::where("aktif_dari","<=", date("Y-m-d"))->where("aktif_hingga", ">=", date("Y-m-d"))->first();
        if($config)
        {
            self::$tahun_anggaran = $config->tahun_anggaran;
        }
    }

    public function getDataFasilitas(Request $request)
    {
        if(!empty($request->client_id))
        {
            $clientId = ClientId::where("client_key", $request->client_id)->first();
            if(!$clientId)
            {
                return  ["message" => "Request Error"];
            }
            else{
                $sqlSelect = "SELECT kode_jenis, nama_jenis, keterangan, CONCAT('memenuhi_',LOWER(`kode_jenis`)) AS syarat_field_name, CONCAT('total_score_',LOWER(`kode_jenis`)) AS score_field_name 
                FROM `jenis_fasilitas`";
                $data = DB::select(DB::raw($sqlSelect));
                return $data;
            }
        }
        else{           
            return  ["message" => "Request Error"];
        }        
    }

    
    public function getDataSurvey(Request $request)
    {

        if(!empty($request->client_id))
        {
            $clientId = ClientId::where("client_key", $request->client_id)->first();
            if(!$clientId)
            {
                return  ["message" => "Request Error"];
            }
            else{
                $sqlSelect = "SELECT `survey`.*, `survey_syarat`.`jawaban` AS rtlh, minat.sesuai_minat, `jenis_fasilitas`.`nama_jenis` FROM `survey`
                JOIN `survey_syarat` ON `survey_syarat`.`nik`=`survey`.`nik` AND `survey_syarat`.`tahun_anggaran`=`survey`.`tahun_anggaran` AND `survey_syarat`.`kode_jenis`='R5' AND `survey_syarat`.`nama_parameter_syarat`='Syarat Rumah Harus RTLH'
                JOIN (
                    SELECT `survey`.`nik`, `survey`.`tahun_anggaran`, IF(
                        IF(`survey`.`kode_jenis`='R1' AND `memenuhi_r1`='ya', 1, 0) +
                        IF(`survey`.`kode_jenis`='R2' AND `memenuhi_r2`='ya', 1, 0) +
                        IF(`survey`.`kode_jenis`='R3' AND `memenuhi_r3`='ya', 1, 0) +
                        IF(`survey`.`kode_jenis`='R4' AND `memenuhi_r4`='ya', 1, 0) +
                        IF(`survey`.`kode_jenis`='R5' AND `memenuhi_r5`='ya', 1, 0) + 
                        IF(`survey`.`kode_jenis`='R6' AND `memenuhi_r6`='ya', 1, 0) > 0, 1, 0
                    ) AS sesuai_minat FROM `survey`
                ) AS minat ON minat.nik=`survey`.`nik` AND minat.tahun_anggaran=`survey`.`tahun_anggaran`
                JOIN `jenis_fasilitas` ON `jenis_fasilitas`.`kode_jenis`=`survey`.`kode_jenis`
                WHERE `survey`.`tahun_anggaran`='".self::$tahun_anggaran."' AND `survey`.`status`=1";

                if(!empty($request->kode_kota))
                {
                    $var = $request->kode_kota;
                    $in =  "'".$var."'";
                    if(str_contains( $var, '|')) {
                        $arr = explode("|",  $var);
                        $in =  "";
                        for($x = 0; $x < count($arr); $x++)
                        {
                            $in.=  "'".$arr[$x]."',";
                        }
                        $in.= substr($in, 0, -1);
                    }

                    $sqlSelect.=" AND `survey`.`kota_domisili` in (".$in.")";
                }
                else{
                    if(!empty($request->kode_provinsi))
                    {
                        $var = $request->kode_provinsi;
                        $in =  "'".$var."'";
                        if(str_contains( $var, '|')) {
                            $arr = explode("|",  $var);
                            $in =  "";
                            for($x = 0; $x < count($arr); $x++)
                            {
                                $in.=  "'".$arr[$x]."',";
                            }
                            $in.= substr($in, 0, -1);
                        }

                        $sqlSelect.=" AND `survey`.`provinsi_domisili` in (".$in.")";
                    }
                }

                if(!empty($request->mbr))
                {
                    $var = $request->mbr;
                    $in =  "'".$var."'";
                    if(str_contains( $var, '|')) {
                        $arr = explode("|",  $var);
                        $in =  "";
                        for($x = 0; $x < count($arr); $x++)
                        {
                            $in.=  "'".$arr[$x]."',";
                        }
                        $in.= strtoupper(substr($in, 0, -1));
                    }

                    $sqlSelect.=" AND `survey`.`tingkat_mbr` in (".$in.")";
                }        

                if(!empty($request->rtlh))
                {
                    $in = $request->rtlh;
                    $sqlSelect.=" AND `survey_syarat`.`jawaban`='".$in."'";
                }

                if(!empty($request->sesuai_minat))
                {
                    $var = $request->sesuai_minat;
                    $in =  "'".$var."'";
                    if(str_contains( $var, '|')) {
                        $arr = explode("|",  $var);
                        $in =  "";
                        for($x = 0; $x < count($arr); $x++)
                        {
                            $in.=  "'".$arr[$x]."',";
                        }
                        $in.= strtoupper(substr($in, 0, -1));
                    }

                    $sqlSelect.=" AND `survey`.`kode_jenis` in (".$in.") AND minat.sesuai_minat=1";
                }
                $data = DB::select(DB::raw($sqlSelect));
                return $data;
            }
        }
        else{           
            return  ["message" => "Request Error"];
        }

        
    }

    public function getDataSyarat(Request $request)
    {

        if(!empty($request->client_id))
        {
            $clientId = ClientId::where("client_key", $request->client_id)->first();
            if(!$clientId)
            {
                return  ["message" => "Request Error"];
            }
            else 
            {              
                
                if(!empty($request->nik))
                {

                    $syarat1 = "SELECT `tahun_anggaran`, `nik`, `nama_parameter_syarat`, `persyaratan`, `jawaban`, IF(`memenuhi_syarat`=1, 'ya', 'tidak') AS memenuhi
                    FROM `survey_syarat` WHERE `tahun_anggaran`='".self::$tahun_anggaran."' AND nik='".$request->nik."' AND kode_jenis='R1'";
                    $data1 = DB::select(DB::raw($syarat1));

                    $syarat2 = "SELECT `tahun_anggaran`, `nik`, `nama_parameter_syarat`, `persyaratan`, `jawaban`, IF(`memenuhi_syarat`=1, 'ya', 'tidak') AS memenuhi
                    FROM `survey_syarat` WHERE `tahun_anggaran`='".self::$tahun_anggaran."' AND nik='".$request->nik."' AND kode_jenis='R2'";
                    $data2 = DB::select(DB::raw($syarat2));

                    $syarat3 = "SELECT `tahun_anggaran`, `nik`, `nama_parameter_syarat`, `persyaratan`, `jawaban`, IF(`memenuhi_syarat`=1, 'ya', 'tidak') AS memenuhi
                    FROM `survey_syarat` WHERE `tahun_anggaran`='".self::$tahun_anggaran."' AND nik='".$request->nik."' AND kode_jenis='R3'";
                    $data3 = DB::select(DB::raw($syarat3));

                    $syarat4 = "SELECT `tahun_anggaran`, `nik`, `nama_parameter_syarat`, `persyaratan`, `jawaban`, IF(`memenuhi_syarat`=1, 'ya', 'tidak') AS memenuhi
                    FROM `survey_syarat` WHERE `tahun_anggaran`='".self::$tahun_anggaran."' AND nik='".$request->nik."' AND kode_jenis='R4'";
                    $data4 = DB::select(DB::raw($syarat4));

                    $syarat5 = "SELECT `tahun_anggaran`, `nik`, `nama_parameter_syarat`, `persyaratan`, `jawaban`, IF(`memenuhi_syarat`=1, 'ya', 'tidak') AS memenuhi
                    FROM `survey_syarat` WHERE `tahun_anggaran`='".self::$tahun_anggaran."' AND nik='".$request->nik."' AND kode_jenis='R5'";
                    $data5 = DB::select(DB::raw($syarat5));

                    $syarat6 = "SELECT `tahun_anggaran`, `nik`, `nama_parameter_syarat`, `persyaratan`, `jawaban`, IF(`memenuhi_syarat`=1, 'ya', 'tidak') AS memenuhi
                    FROM `survey_syarat` WHERE `tahun_anggaran`='".self::$tahun_anggaran."' AND nik='".$request->nik."' AND kode_jenis='R6'";
                    $data6 = DB::select(DB::raw($syarat6));

                    $data["R1"] = $data1;
                    $data["R2"] = $data2;
                    $data["R3"] = $data3;
                    $data["R4"] = $data4;
                    $data["R5"] = $data5;
                    $data["R6"] = $data6;
    
                }
                else{
                    $data = ["message" => "No NIK given"];
                }
                return $data; 

            }
        }
        else{           
            return  ["message" => "Request Error"];
        }

        
    }

    public function getDataScoring(Request $request)
    {
        if(!empty($request->client_id))
        {
            $clientId = ClientId::where("client_key", $request->client_id)->first();
            if(!$clientId)
            {
                return  ["message" => "Request Error"];
            }
            else{
                if(!empty($request->nik))
                {
                    $syarat1 = "SELECT  `survey_scoring`.`nama_parameter`, `survey_scoring`.`jawaban_survey`, `survey_scoring`.`score_value`
                    FROM `survey_scoring` WHERE `survey_scoring`.`tahun_anggaran`='".self::$tahun_anggaran."' AND `survey_scoring`.`kode_jenis`='R1' AND `survey_scoring`.`nik`='".$request->nik."'";
                    $data1 = DB::select(DB::raw($syarat1));

                    $syarat2 = "SELECT  `survey_scoring`.`nama_parameter`, `survey_scoring`.`jawaban_survey`, `survey_scoring`.`score_value`
                    FROM `survey_scoring` WHERE `survey_scoring`.`tahun_anggaran`='".self::$tahun_anggaran."' AND `survey_scoring`.`kode_jenis`='R2' AND `survey_scoring`.`nik`='".$request->nik."'";
                    $data2 = DB::select(DB::raw($syarat2));

                    $syarat3 = "SELECT  `survey_scoring`.`nama_parameter`, `survey_scoring`.`jawaban_survey`, `survey_scoring`.`score_value`
                    FROM `survey_scoring` WHERE `survey_scoring`.`tahun_anggaran`='".self::$tahun_anggaran."' AND `survey_scoring`.`kode_jenis`='R3' AND `survey_scoring`.`nik`='".$request->nik."'";
                    $data3 = DB::select(DB::raw($syarat3));

                    $syarat4 = "SELECT  `survey_scoring`.`nama_parameter`, `survey_scoring`.`jawaban_survey`, `survey_scoring`.`score_value`
                    FROM `survey_scoring` WHERE `survey_scoring`.`tahun_anggaran`='".self::$tahun_anggaran."' AND `survey_scoring`.`kode_jenis`='R4' AND `survey_scoring`.`nik`='".$request->nik."'";
                    $data4 = DB::select(DB::raw($syarat4));

                    $syarat5 = "SELECT  `survey_scoring`.`nama_parameter`, `survey_scoring`.`jawaban_survey`, `survey_scoring`.`score_value`
                    FROM `survey_scoring` WHERE `survey_scoring`.`tahun_anggaran`='".self::$tahun_anggaran."' AND `survey_scoring`.`kode_jenis`='R5' AND `survey_scoring`.`nik`='".$request->nik."'";
                    $data5 = DB::select(DB::raw($syarat5));

                    $syarat6 = "SELECT  `survey_scoring`.`nama_parameter`, `survey_scoring`.`jawaban_survey`, `survey_scoring`.`score_value`
                    FROM `survey_scoring` WHERE `survey_scoring`.`tahun_anggaran`='".self::$tahun_anggaran."' AND `survey_scoring`.`kode_jenis`='R6' AND `survey_scoring`.`nik`='".$request->nik."'";
                    $data6 = DB::select(DB::raw($syarat6));

                    $data["R1"] = $data1;
                    $data["R2"] = $data2;
                    $data["R3"] = $data3;
                    $data["R4"] = $data4;
                    $data["R5"] = $data5;
                    $data["R6"] = $data6;          
                    
                }
                else{
                    $data = ["message" => "No NIK given"];
                }
                return $data; 
            }
        }
        else{           
            return  ["message" => "Request Error"];
        }
        
    }
}

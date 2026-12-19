<?php

namespace App\Entity;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Eloquent\Model;
class Wilayah extends Model
{
    protected $table = 'wilayah';
    protected $primaryKey = 'kode_wilayah';
    public $incrementing = false;
    public $timestamps = false;

    public static function getAllWilayah($jenis, $parent = null)
    {        
        switch ($jenis){
            
            case "provinsi" :
                $sqlStmt = "SELECT * FROM `wilayah` WHERE LENGTH(kode_wilayah)=2 AND kode_wilayah not in ('00') ORDER BY nama ASC"; 
            break;

            case "kota" :
                $where = "";
                if(!empty($parent)) {
                    $where = "AND SUBSTRING(kode_wilayah, 1, 2)='".$parent."'";
                }
                $sqlStmt = "SELECT * FROM `wilayah` WHERE LENGTH(kode_wilayah)=4 $where ORDER BY nama ASC";      
            break;

            case "kecamatan" :                
                $where = "";
                if(!empty($parent)) {
                    $where = "AND SUBSTRING(kode_wilayah, 1, 4)='".$parent."'";
                }
                $sqlStmt = "SELECT * FROM `wilayah` WHERE LENGTH(kode_wilayah)=6 $where ORDER BY nama ASC"; 
            break;

            case "kelurahan" :                
                $where = "";
                if(!empty($parent)) {
                    $where = "AND SUBSTRING(kode_wilayah, 1, 6)='".$parent."'";
                }
                $sqlStmt = "SELECT * FROM `wilayah` WHERE LENGTH(kode_wilayah)=10 $where ORDER BY nama ASC"; 
            break;
        }        
        $data = DB::select(DB::raw($sqlStmt));
        return $data;
    } 
    
}
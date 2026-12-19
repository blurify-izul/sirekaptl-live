<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DataTables;
use App\Entity\Wilayah;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class WilayahController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $sqlStmt = "SELECT 
                CONCAT(provinsi.`kode_wilayah`,' - ', `provinsi`.`nama`) AS nama_provinsi,
                CONCAT(kota.`kode_wilayah`,' - ', `kota`.`nama`) AS nama_kota,
                CONCAT(kecamatan.`kode_wilayah`,' - ', `kecamatan`.`nama`) AS nama_kecamatan,
                CONCAT(kelurahan.`kode_wilayah`,' - ', `kelurahan`.`nama`) AS nama_kelurahan
                FROM `wilayah` AS provinsi 
                JOIN wilayah AS kota ON SUBSTRING(kota.`kode_wilayah`,1,2)=provinsi.`kode_wilayah` AND LENGTH(kota.kode_wilayah)=4
                JOIN wilayah AS kecamatan ON SUBSTRING(kecamatan.`kode_wilayah`,1,4)=kota.`kode_wilayah` AND LENGTH(kecamatan.kode_wilayah)=6
                JOIN wilayah AS kelurahan ON SUBSTRING(kelurahan.`kode_wilayah`,1,6)=kecamatan.`kode_wilayah` AND LENGTH(kelurahan.kode_wilayah)=10
                ";

            $data = DB::select(DB::raw($sqlStmt));
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridWilayah');
    }

    public function provinsi(Request $request)
    {
        if ($request->ajax()) {
            $data = Wilayah::getAllWilayah("provinsi");
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridProvinsi');
    }
  
    public function kota(Request $request)
    {
        if ($request->ajax()) {
            $sqlStmt = "SELECT `provinsi`.`kode_wilayah` AS kode_provinsi, `provinsi`.`nama` AS nama_provinsi,
            `kota`.`kode_wilayah` AS kode_kota, `kota`.`nama` AS nama_kota
            FROM `wilayah` AS provinsi 
            JOIN wilayah AS kota ON SUBSTRING(kota.`kode_wilayah`,1,2)=provinsi.`kode_wilayah` AND LENGTH(kota.kode_wilayah)=4";

            //WHERE SUBSTRING(kota.`kode_wilayah`,1,2)='xxx' ORDER BY `kota`.`nama` ASC";

            $data = DB::select(DB::raw($sqlStmt));
            if(!empty($request->provinsi))
            {
                $sqlStmt = "SELECT `provinsi`.`kode_wilayah` AS kode_provinsi, `provinsi`.`nama` AS nama_provinsi,
                `kota`.`kode_wilayah` AS kode_kota, `kota`.`nama` AS nama_kota
                FROM `wilayah` AS provinsi 
                JOIN wilayah AS kota ON SUBSTRING(kota.`kode_wilayah`,1,2)=provinsi.`kode_wilayah` AND LENGTH(kota.kode_wilayah)=4
                WHERE SUBSTRING(kota.`kode_wilayah`,1,2)='".$request->provinsi."' ORDER BY `kota`.`nama` ASC";

            $data = DB::select(DB::raw($sqlStmt));
            }
            

            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        return view('grid.gridKota');
    }
  
    public function kecamatan(Request $request)
    {
        if ($request->ajax()) {
            $sqlStmt = "SELECT
                `provinsi`.`kode_wilayah` AS kode_provinsi, `provinsi`.`nama` AS nama_provinsi,
                `kota`.`kode_wilayah` AS kode_kota, `kota`.`nama` AS nama_kota,
                `kecamatan`.`kode_wilayah` AS kode_kecamatan, `kecamatan`.`nama` AS nama_kecamatan
                FROM `wilayah` AS provinsi 
                JOIN wilayah AS kota ON SUBSTRING(kota.`kode_wilayah`,1,2)=provinsi.`kode_wilayah` AND LENGTH(kota.kode_wilayah)=4
                JOIN wilayah AS kecamatan ON SUBSTRING(kecamatan.`kode_wilayah`,1,4)=kota.`kode_wilayah` AND LENGTH(kecamatan.kode_wilayah)=6
                WHERE SUBSTRING(kecamatan.`kode_wilayah`,1,4)='xxx' ORDER BY `kecamatan`.`nama` ASC";

                $data = DB::select(DB::raw($sqlStmt));
                //dd($data);
            if(!empty($request->kota))
            {
                $sqlStmt = "SELECT
                `provinsi`.`kode_wilayah` AS kode_provinsi, `provinsi`.`nama` AS nama_provinsi,
                `kota`.`kode_wilayah` AS kode_kota, `kota`.`nama` AS nama_kota,
                `kecamatan`.`kode_wilayah` AS kode_kecamatan, `kecamatan`.`nama` AS nama_kecamatan
                FROM `wilayah` AS provinsi 
                JOIN wilayah AS kota ON SUBSTRING(kota.`kode_wilayah`,1,2)=provinsi.`kode_wilayah` AND LENGTH(kota.kode_wilayah)=4
                JOIN wilayah AS kecamatan ON SUBSTRING(kecamatan.`kode_wilayah`,1,4)=kota.`kode_wilayah` AND LENGTH(kecamatan.kode_wilayah)=6
                WHERE SUBSTRING(kecamatan.`kode_wilayah`,1,4)='".$request->kota."' ORDER BY `kecamatan`.`nama` ASC";

                $data = DB::select(DB::raw($sqlStmt));
            }
            

            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
        } 
        
        return view('grid.gridKecamatan');
    }

    public function kelurahan(Request $request)
    {
        if ($request->ajax()) {
            $sqlStmt = "SELECT
                `provinsi`.`kode_wilayah` AS kode_provinsi, `provinsi`.`nama` AS nama_provinsi,
                `kota`.`kode_wilayah` AS kode_kota, `kota`.`nama` AS nama_kota,
                `kecamatan`.`kode_wilayah` AS kode_kecamatan, `kecamatan`.`nama` AS nama_kecamatan,
                `kelurahan`.`kode_wilayah` AS kode_kelurahan, `kelurahan`.`nama` AS nama_kelurahan
                FROM `wilayah` AS provinsi 
                JOIN wilayah AS kota ON SUBSTRING(kota.`kode_wilayah`,1,2)=provinsi.`kode_wilayah` AND LENGTH(kota.kode_wilayah)=4
                JOIN wilayah AS kecamatan ON SUBSTRING(kecamatan.`kode_wilayah`,1,4)=kota.`kode_wilayah` AND LENGTH(kecamatan.kode_wilayah)=6
                JOIN wilayah AS kelurahan ON SUBSTRING(kelurahan.`kode_wilayah`,1,4)=kota.`kode_wilayah` AND LENGTH(kelurahan.kode_wilayah)=10
                WHERE SUBSTRING(kelurahan.`kode_wilayah`,1,4)='xxx' ORDER BY `kecamatan`.`nama`, `kelurahan`.`nama` ASC";

            $data = DB::select(DB::raw($sqlStmt));

            if(!empty($request->kecamatan))
            {
                $sqlStmt = "SELECT
                `provinsi`.`kode_wilayah` AS kode_provinsi, `provinsi`.`nama` AS nama_provinsi,
                `kota`.`kode_wilayah` AS kode_kota, `kota`.`nama` AS nama_kota,
                `kecamatan`.`kode_wilayah` AS kode_kecamatan, `kecamatan`.`nama` AS nama_kecamatan,
                `kelurahan`.`kode_wilayah` AS kode_kelurahan, `kelurahan`.`nama` AS nama_kelurahan
                FROM `wilayah` AS provinsi 
                JOIN wilayah AS kota ON SUBSTRING(kota.`kode_wilayah`,1,2)=provinsi.`kode_wilayah` AND LENGTH(kota.kode_wilayah)=4
                JOIN wilayah AS kecamatan ON SUBSTRING(kecamatan.`kode_wilayah`,1,4)=kota.`kode_wilayah` AND LENGTH(kecamatan.kode_wilayah)=6
                JOIN wilayah AS kelurahan ON SUBSTRING(kelurahan.`kode_wilayah`,1,6)=kecamatan.`kode_wilayah` AND LENGTH(kelurahan.kode_wilayah)=10
                WHERE SUBSTRING(kelurahan.`kode_wilayah`,1,6)='".$request->kecamatan."' ORDER BY `kecamatan`.`nama`, `kelurahan`.`nama` ASC";

                $data = DB::select(DB::raw($sqlStmt));
            }
            return DataTables::of($data)->escapeColumns([])->addIndexColumn()->make(true);
            
        } 
        return view('grid.gridKelurahan');
    }

    public function getSubWilayah($kode)
    {
        $selectSub = "kelurahan";
        if(strlen($kode) === 2)
        {
            $selectSub = "kota";
        }
        else if(strlen($kode) === 4)
        {
            $selectSub = "kecamatan";
        }

        $data = Wilayah::getAllWilayah($selectSub, $kode);
        return response()->json($data); 
    }    
    
    public function browseLatLon()
    {
        return view('browse.browseLatLon');
    }

}

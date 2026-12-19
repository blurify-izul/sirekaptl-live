<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Entity\Survey;
use App\Entity\Config;
use App\Entity\ClientId;
use App\Entity\Mailbox;
use Illuminate\Http\Request;

class SetDataController extends Controller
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

    public function updateSurvey(Request $request)
    {
        if(!empty($request->client_id))
        {
            $clientId = ClientId::where("client_key", $request->client_id)->first();
            if(!$clientId)
            {
                return  ["message" => "Request Error"];
            }
            else{

                if(!empty($request->nik) && !empty($request->status))
                {
                    $survey = Survey::where("nik", $request->nik)->where("tahun_anggaran", self::$tahun_anggaran)->first();
                    
                    if(!$survey)
                    {
                        return ["message" => "Undefine NIK"];
                    }

                    if(!empty($request->kode_jenis))
                    {
                        $survey->kode_jenis_final = strtoupper($request->kode_jenis);
                    }
                    $survey->status = $request->status;
                    $update = $survey->save();
                    if($update)
                    {
                        self::writeMailbox($request->nik);
                        return ["message" => "update success"];
                    }
                    
                }
                else {
                    return ["message" => "No NIK given or Status info is empty"];  
                } 
            }
        }
        else{           
            return  ["message" => "Request Error"];
        }        
    }

    public static function writeMailbox($nik)
    {
        $survey = Survey::where("nik", $nik)->first();

        $namaStatus = "Mengajukan";
        switch($survey->status)
        {
            case 2:
                $namaStatus = "Lolos Subsidi Checking";
            break;

            case 3:
                $namaStatus = "Follow Up/Konfirmasi Bank";
            break;

            case 4:
                $namaStatus = "Lolos Pengujian Bank";
            break;

            case 5:
                $namaStatus = "Berita Acara dari PDPP";
            break;

            case 6:
                $namaStatus = "Sudah Cair";
            break;

            case 11:
                $namaStatus = "Gagal Subsidi Checking";
            break;

            case 12:
                $namaStatus = "Gagal Uji Bank";
            break;
        }

        $sqlLokasi = "SELECT `provinsi`.`nama` AS nama_provinsi, `kota`.`nama` AS nama_kota, `kecamatan`.`nama` AS nama_kecamatan, kelurahan.nama AS nama_kelurahan 
            FROM `wilayah` AS kelurahan
            JOIN `wilayah` AS kecamatan ON `kecamatan`.`kode_wilayah`=SUBSTR(`kelurahan`.`kode_wilayah`, 1, 6)
            JOIN `wilayah` AS kota ON `kota`.`kode_wilayah`=SUBSTR(`kelurahan`.`kode_wilayah`, 1, 4)
            JOIN `wilayah` AS provinsi ON `provinsi`.`kode_wilayah`=SUBSTR(`kelurahan`.`kode_wilayah`,1,2)
            WHERE `kelurahan`.`kode_wilayah`='".$survey->kelurahan_domisili."'";

        $lokasi = DB::select(DB::raw($sqlLokasi))[0];

        $bodyEmail = "<p>Data dibawah ini adalah informasi profile anda:</p>
                        <table style='width:100%;'>
                        <tbody>
                            <tr>
                                <td style='width: 20%;'>Nama</td>
                                <td style='width: 80%;'>".$survey->nama_lengkap."</td>
                            </tr>
                            <tr>
                                <td>NIK</td>
                                <td>".$survey->nik."</td>
                            </tr>
                            <tr>
                                <td>Kelamin</td>
                                <td>".$survey->gender."</td>
                            </tr>
                            <tr>
                                <td>Nomor HP</td>
                                <td>".$survey->no_hp."</td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td>".$survey->email."</td>
                            </tr>
                            <tr>
                                <td style='vertical-align:top'>Alamat Domisili</td>
                                <td style='vertical-align:top'>".$survey->detail_alamat.", ".$lokasi->nama_kelurahan.", Kec. ".$lokasi->nama_kecamatan."<br>
                                ".$lokasi->nama_kota.", ".$lokasi->nama_provinsi."</td>
                            </tr>
                            </tbody>
                        </table>
                        <p>Data diatas telah tersimpan sebagai pihak yang mengajukan permohonan bantuan hunian dari pemerintah, mohon agar selalu memeriksa email anda untuk perkembangan dan update dari kami.</p>
                        <p style='font-size:18px;text-align:center'>Status Permohonan Anda:<br><span style='font-weight:bold;  color:#09F; text-transform:uppercase'>".$namaStatus."</span></p>
                        <hr />";

        $mailbox = new Mailbox;
        $mailbox->destination = $survey->email;
        $mailbox->subject = "Status Permohonan Anda Pada RumaHQu";
        $mailbox->body_email = $bodyEmail;
        $mailbox->sent_status = 0;
        $saved = $mailbox->save();
        return $saved;    
    }


}
<?php

namespace App\Http\Controllers;

use App\Entity\Jabatan;
use App\Entity\Bank;
use App\Entity\Level0;
use App\Entity\Level1;
use App\Entity\Level2;
use App\Entity\Level3;
use App\Entity\Level4;
use App\Entity\Satker;
use App\Entity\PICTindakLanjut;
use App\Entity\SetoranTindakLanjut;
use Illuminate\Http\Request;
use DataTables;
use App\Helpers\GlobalVars;
use Illuminate\Support\Facades\DB;

class TindakLanjutController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function formUpdateTL($id, $idSatker, $idTL = null)
    {   
        $data = Level3::forModuleUser(auth()->user())->with("rekomendasi")->with("rekomendasi.temuan.lhp")->with("satker")->where("id_rekomendasi", $id)->where("id_satker", $idSatker)->firstOrFail();
        //dd($data);
        $idLHP = $data->id_lhp;
        $idRekomSatker = $data->id;

        /*
        $sqlStmt = "SELECT 
                    ifnull(sum(nilai_tl_setoran_idr+nilai_tl_dokumen_idr+nilai_tl_perbaikan_idr),0) as nilai_reach_tl_idr, 
                    ifnull(sum(nilai_tl_setoran_usd+nilai_tl_dokumen_usd+nilai_tl_perbaikan_usd),0) as nilai_reach_tl_usd, 
                    ifnull(sum(nilai_tl_setoran_eu+nilai_tl_dokumen_eu+nilai_tl_perbaikan_eu),0) as nilai_reach_tl_eu 
                    FROM `ptl_level_4`
                    WHERE `id_rekom_satker`='".$idRekomSatker."'";
        $reach = DB::select(DB::raw($sqlStmt))[0];
        */

        $reach = Level4::getNilaiKerugian($id, $idSatker,  $idRekomSatker);        
        $satker = Satker::find($idSatker);
        $jabatan = Jabatan::where('is_active', 1)->orderBy('jabatan')->get();
        $bank = Bank::where('is_active', 1)->orderBy('nama')->get();        

        $edit = null;        
        $flowStatus = null;
        $details = SetoranTindakLanjut::where('id_rekom_satker', $idRekomSatker)->orderBy('id')->get();
        $edit = $details->isNotEmpty();
        
        /*
        if(!empty($idTL))
        {
            $edit = Level4::find($idTL);  
            $flowStatus = Level4::flowStatus($edit->id);
        }
        */
        
        return view('forms.formTindakLanjut', compact("id", "data", "idLHP", "satker", "idRekomSatker", "edit", "jabatan", "flowStatus", "bank", "reach", "details"));
    }
    
    public function formRiwayatTL($id, $idSatker)
    {   
        $data = Level3::forModuleUser(auth()->user())->with("rekomendasi.temuan.lhp")->where("id_rekomendasi", $id)->where("id_satker", $idSatker)->firstOrFail();
        //dd($data);
        $idLHP = $data->id_lhp;
        $satker = Satker::find($idSatker);
        //dd($data->id);
        $history = Level4::where("id_rekom_satker", $data->id)->with("status_siptl")->with("status_unor")->orderBy("no_urut", "desc")->get();
        //dd($history);
        $idRekomSatker = $data->id;

        /*
        $sqlStmt = "SELECT 
                    IFNULL(sum(nilai_tl_setoran_idr+nilai_tl_dokumen_idr+nilai_tl_perbaikan_idr),0) as nilai_reach_tl_idr, 
                    IFNULL(sum(nilai_tl_setoran_usd+nilai_tl_dokumen_usd+nilai_tl_perbaikan_usd),0) as nilai_reach_tl_usd, 
                    IFNULL(sum(nilai_tl_setoran_eu+nilai_tl_dokumen_eu+nilai_tl_perbaikan_eu),0) as nilai_reach_tl_eu 
                    FROM `ptl_level_4`
                    WHERE `id_rekom_satker`='".$idRekomSatker."'";
        $reach = DB::select(DB::raw($sqlStmt))[0];
        */
        $reach = Level4::getNilaiKerugian($id, $idSatker,  $idRekomSatker); 

        return view('forms.formListTL', compact("data", "idLHP", "satker", "id", "history", "reach", "idSatker"));
    }

    // Terima 123.456,78 dan 123,456.78. Satu pemisah dengan tiga angka
    // di belakangnya adalah pemisah ribuan, bukan pecahan mata uang.
    private static function parseSetoran($value): ?string
    {
        if ($value === null || $value === '') {
            return '';
        }
        if (!is_scalar($value)) {
            return null;
        }
        $value = trim((string) $value);
        if (preg_match('/^(?:\d+|\d{1,3}(?:\.\d{3})+)(?:,\d{1,2})?$/D', $value)) {
            return str_replace(['.', ','], ['', '.'], $value);
        }
        if (preg_match('/^(?:\d+|\d{1,3}(?:,\d{3})+)(?:\.\d{1,2})?$/D', $value)) {
            return str_replace(',', '', $value);
        }
        return null;
    }

    public function save(Request $request)
    {
        // Verifikasi seluruh referensi sebelum menyimpan TL dan rincian setoran.
        $request->validate([
            'id_rekom_satker' => 'required|integer|min:1',
            'id' => 'nullable|integer|min:0',
            'jumlahRowSetoran' => 'nullable|integer|min:0',
        ]);
        $plot = Level3::forModuleUser($request->user())->with('satker')
            ->whereKey($request->input('id_rekom_satker'))->firstOrFail();
        $request->attributes->set('audit_ref', $plot->no_reff_idt);
        if ($request->input('id')) {
            Level4::where('id_rekom_satker', $plot->id)
                ->whereKey($request->input('id'))->firstOrFail();
        }
        $request->merge([
            'id_lhp' => $plot->id_lhp,
            'id_rekomendasi' => $plot->id_rekomendasi,
            'id_satker' => $plot->id_satker,
            'kode_satker' => $plot->satker->kode,
            'nomor_lhp' => $plot->nomor_lhp,
            'no_reff_idt' => $plot->no_reff_idt,
        ]);
        if ($plot->rekomendasi->is_setoran === 'ya') {
            $request->validate(['jumlahRowSetoran' => 'required|integer|min:1']);
            $rules = [];
            for ($i = 1; $i <= (int) $request->jumlahRowSetoran; $i++) {
                $rules["skema_tl$i"] = ['required', \Illuminate\Validation\Rule::in(array_keys(SetoranTindakLanjut::SKEMA_TL))];
                $rules["nilai_tl_setoran_idr$i"] = 'required';
                if ($request->input("skema_tl$i") === 'setoran') {
                    $rules["ntpn_setoran$i"] = 'required|string|max:300';
                    $rules["id_bank_setoran$i"] = 'nullable|integer|exists:bank,id,is_active,1';
                }
            }
            $request->validate($rules);
        }
        $request->merge(['setoran_bank' => $plot->rekomendasi->is_setoran]);
        $amounts = [];
        foreach ($request->all() as $key => $value) {
            if (preg_match('/^setoran_id\d+$/D', $key) && !empty($value)) {
                abort_unless(is_scalar($value) && ctype_digit((string) $value), 422);
                SetoranTindakLanjut::where('id_rekom_satker', $plot->id)
                    ->whereKey($value)->firstOrFail();
            }
            if (!preg_match('/^nilai_tl_setoran_(idr|usd|eu|krw)\d+$/D', $key)) {
                continue;
            }
            $amounts[$key] = self::parseSetoran($value);
            if ($amounts[$key] === null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    $key => 'Format nilai setoran tidak valid. Contoh: 125.000.000,50.',
                ]);
            }
        }
        $request->merge($amounts);
   
        self::$notif = "Data berhasil tersimpan";
        self::$type = "success";
        $data = null;
        
        try
        {            
            $accessType = "add_data";
            $workFlowStatus = (int) $request->workflow_status;
            if(!empty($request->id))
            {   
                $accessType = "edit_data";
            
                $data = Level4::where('id_rekom_satker', $plot->id)->whereKey($request->id)->firstOrFail();
                $data->modified_date = date("Y-m-d H:i:s");
                $data->modified_user = session('user')->name;                            
                $data->workflow_status = $workFlowStatus;
            }
            else{
                $data = new Level4;
                $data->add_date = date("Y-m-d H:i:s");
                $data->add_user = session('user')->name;
                $data->no_urut = Level4::getNomorUrut($request->id_rekom_satker);
                $data->id_status_unor = 0;
                $data->id_status_siptl = 0;                            
                $data->workflow_status = 0;
            }

            $data->id_rekom_satker = $request->id_rekom_satker;
            $data->id_lhp = $request->id_lhp;
            $data->tanggal_tl = $request->tanggal_tl;
            $data->rencana_aksi = $request->rencana_aksi;
            $data->setoran_bank = $request->setoran_bank;
            $data->nptn = $request->nptn;
            $data->tl_user = session('user')->tl_user;
            $data->judul_tl = $request->judul_tl;
            $data->uraian_tl = $request->uraian_tl;    
            $data->id_bank_setoran = $request->id_bank_setoran;
            
            if(!empty($request->file('file_tl')))
            {
                $file_tl = $request->file('file_tl');
                $file_tl_name = $request->id_rekom_satker.'_'.date("His").'_'.str_replace(' ', '', $file_tl->getClientOriginalName());
                $file_tl->move('public/assets/upload_file/', $file_tl_name);                
                $data->file_tl = $file_tl_name;
            }
            DB::transaction(function () use ($data, $request, $accessType) {
                $data->save();

                GlobalVars::writeLog($accessType, "ptl_level_4", "id", $data->id);
                $this->saveDetail($request, $data->id);
            });

        }
        catch(\Exception $e)
        {
            self::$notif = "Data gagal disimpan!";
            self::$type = "error";
            self::$errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => self::$type, "notification" => self::$notif, "exception" => self::$errorException]); 
        return redirect(url('/tl-form/'.$request->id_rekomendasi.'/'.$request->id_satker));
    }

    public function saveDetail($request, $id)
    {
        /*
        PICTindakLanjut::where("id_ptl", $id)->delete();
        
        // Penyimpanan PIC
        $totalRow = $request->last_id;
        for($x = 1; $x <= $totalRow; $x++)
        {
            $nip = "nip".$x;
            $nama_lengkap = "nama_lengkap".$x;
            $id_jabatan = "id_jabatan".$x;
            if(!empty($request->$nip))
            {
                $data = new PICTindakLanjut;
                $data->id_ptl = $id;
                $data->nip = $request->$nip;
                $data->nama_lengkap = $request->$nama_lengkap;
                $data->id_jabatan = $request->$id_jabatan;
                $data->add_date = date("Y-m-d H:i:s");
                $data->add_user = session('user')->name;
                $data->save();
            }
        }
        */

        // Penyimpanan Bukti Setor
        if($request->setoran_bank === "ya")
        {
            $total_nilai_tl_idr = 0;
            $total_nilai_tl_usd = 0;
            $total_nilai_tl_eu = 0;
            $total_nilai_tl_krw = 0;

            //SetoranTindakLanjut::where("id_ptl", $id)->delete();
            $totalItemSetoran = $request->jumlahRowSetoran;
            for($x = 1; $x <= (int) $totalItemSetoran; $x++)
            {
                
                $ntpn = "ntpn_setoran".$x;
                $tl_idr = "nilai_tl_setoran_idr".$x;
                $tl_usd = "nilai_tl_setoran_usd".$x;
                $tl_eu = "nilai_tl_setoran_eu".$x;
                $tl_krw = "nilai_tl_setoran_krw".$x;
                $id_bank = "id_bank_setoran".$x;
                $file = "file_setoran".$x;
                $catatan = "catatan_setoran".$x;
                $item_id = "setoran_id".$x;
            
                $skema = $request->input("skema_tl$x");
                $isSetoran = $skema === 'setoran';
                $total_nilai_tl_idr =  $total_nilai_tl_idr + (float) str_replace(",", "", $request->$tl_idr);
                $total_nilai_tl_usd = $total_nilai_tl_usd + (float) str_replace(",", "", $request->$tl_usd);
                $total_nilai_tl_eu = $total_nilai_tl_eu+ (float) str_replace(",", "", $request->$tl_eu);
                $total_nilai_tl_krw = $total_nilai_tl_krw+ (float) str_replace(",", "", $request->$tl_krw);

                if((int) $request->$item_id > 0)
                {
                    $data = SetoranTindakLanjut::where('id_rekom_satker', $request->id_rekom_satker)
                        ->whereKey($request->$item_id)->firstOrFail();
                }
                else{
                    $data = new SetoranTindakLanjut;
                }

                $data->id_ptl = $id;
                // Pertahankan kunci jenis lama. Skema baris dibaca dari skema_tl.
                if (!$data->exists) {
                    $data->jenis = 'setoran';
                }
                $data->skema_tl = $skema;
                $data->ntpn = $isSetoran ? $request->$ntpn : null;
                $data->id_rekom_satker = $request->id_rekom_satker;
                $data->nomor_lhp = $request->nomor_lhp;
                $data->no_reff_idt = $request->no_reff_idt;
                $data->kode_satker = $request->kode_satker;
                $data->nilai_tl_idr = (float) str_replace(",", "", $request->$tl_idr);
                $data->nilai_tl_usd = (float) str_replace(",", "", $request->$tl_usd);
                $data->nilai_tl_eu = (float) str_replace(",", "", $request->$tl_eu);
                $data->nilai_tl_krw = (float) str_replace(",", "", $request->$tl_krw);
                $data->id_bank = $isSetoran ? $request->$id_bank : null;
                $data->description = $request->$catatan;



                if(!empty($request->file($file)))
                {
                    $evidence_file = $request->file($file);
                    $evidence_file_name = date("His")."_buktiSetorNTPN_".str_replace(' ', '',$request->$ntpn).'_'.str_replace(' ', '', $evidence_file->getClientOriginalName());
                    $evidence_file->move('public/assets/upload_file/', $evidence_file_name);                
                    $data->evidence_file = $evidence_file_name;
                }

                $data->add_date = date("Y-m-d H:i:s");
                $data->add_user = session('user')->name;
                $data->save();
            }
            
            /*
            $totalItemDokumen = $request->jumlahRowDokumen;
            for($x = 1; $x <= (int) $totalItemDokumen; $x++)
            {   
                $ntpn = "ntpn_dokumen".$x;
                $tl_idr = "nilai_tl_dokumen_idr".$x;
                $tl_usd = "nilai_tl_dokumen_usd".$x;
                $tl_eu = "nilai_tl_dokumen_eu".$x;
                $tl_krw = "nilai_tl_dokumen_krw".$x;
                $file = "file_dokumen".$x;
                $catatan = "catatan_dokumen".$x;
                $item_id = "dokumen_id".$x;
            
                if(!empty($request->$tl_idr))
                {
                    $total_nilai_tl_idr =  $total_nilai_tl_idr + (float) str_replace(",", "", $request->$tl_idr);
                    $total_nilai_tl_usd = $total_nilai_tl_usd + (float) str_replace(",", "", $request->$tl_usd);
                    $total_nilai_tl_eu = $total_nilai_tl_eu+ (float) str_replace(",", "", $request->$tl_eu);
                    $total_nilai_tl_krw = $total_nilai_tl_krw+ (float) str_replace(",", "", $request->$tl_krw);

                    if((int) $request->$item_id > 0)
                    {
                        $data = SetoranTindakLanjut::where('id_rekom_satker', $request->id_rekom_satker)
                            ->whereKey($request->$item_id)->firstOrFail();
                    }
                    else{
                        $data = new SetoranTindakLanjut;
                    }
                    
                    $data->id_ptl = $id;
                    $data->jenis = "dokumen";
                    $data->ntpn = "0";
                    $data->nilai_tl_idr = (float) str_replace(",", "", $request->$tl_idr);
                    $data->nilai_tl_usd = (float) str_replace(",", "", $request->$tl_usd);
                    $data->nilai_tl_eu = (float) str_replace(",", "", $request->$tl_eu);
                    $data->nilai_tl_krw = (float) str_replace(",", "", $request->$tl_krw);
                    $data->description = $request->$catatan;
                    
                    if(!empty($request->file($file)))
                    {
                        $evidence_file = $request->file($file);
                        $evidence_file_name = date("His")."_pertanggungjawabanNTPN_".str_replace(' ', '',$request->$ntpn).'_'.str_replace(' ', '', $evidence_file->getClientOriginalName());
                        $evidence_file->move('public/assets/upload_file/', $evidence_file_name);                
                        $data->evidence_file = $evidence_file_name;
                    }

                    $data->add_date = date("Y-m-d H:i:s");
                    $data->add_user = session('user')->name;
                    $data->save();
                }
            }

            $totalItemPerbaikan = $request->jumlahRowPerbaikan;
            for($x = 1; $x <= (int) $totalItemPerbaikan; $x++)
            {
                
                $ntpn = "ntpn_perbaikan".$x;
                $tl_idr = "nilai_tl_perbaikan_idr".$x;
                $tl_usd = "nilai_tl_perbaikan_usd".$x;
                $tl_eu = "nilai_tl_perbaikan_eu".$x;
                $file = "file_perbaikan".$x;
                $catatan = "catatan_perbaikan".$x;
                $item_id = "perbaikan_id".$x;
            
                if(!empty($request->$tl_idr))
                {
                    $total_nilai_tl_idr =  $total_nilai_tl_idr + (float) str_replace(",", "", $request->$tl_idr);
                    $total_nilai_tl_usd = $total_nilai_tl_usd + (float) str_replace(",", "", $request->$tl_usd);
                    $total_nilai_tl_eu = $total_nilai_tl_eu+ (float) str_replace(",", "", $request->$tl_eu);

                    if((int) $request->$item_id > 0)
                    {
                        $data = SetoranTindakLanjut::where('id_rekom_satker', $request->id_rekom_satker)
                            ->whereKey($request->$item_id)->firstOrFail();
                    }
                    else{
                        $data = new SetoranTindakLanjut;
                    }

                    $data->id_ptl = $id;
                    $data->jenis = "perbaikan";
                    $data->ntpn = "0";
                    $data->nilai_tl_idr = (float) str_replace(",", "", $request->$tl_idr);
                    $data->nilai_tl_usd = (float) str_replace(",", "", $request->$tl_usd);
                    $data->nilai_tl_eu = (float) str_replace(",", "", $request->$tl_eu);
                    $data->description = $request->$catatan;
                    
                    if(!empty($request->file($file)))
                    {
                        $evidence_file = $request->file($file);
                        $evidence_file_name = date("His")."_perbaikanNTPN_".str_replace(' ', '',$request->$ntpn).'_'.str_replace(' ', '', $evidence_file->getClientOriginalName());
                        $evidence_file->move('public/assets/upload_file/', $evidence_file_name);                
                        $data->evidence_file = $evidence_file_name;
                    }

                    $data->add_date = date("Y-m-d H:i:s");
                    $data->add_user = session('user')->name;
                    $data->save();
                }
            }
            */

            //dd($total_nilai_tl_idr);

            $data = Level4::find($id);
            $data->nilai_tl_idr = $total_nilai_tl_idr;
            $data->nilai_tl_usd = $total_nilai_tl_usd;                            
            $data->nilai_tl_eu = $total_nilai_tl_eu;                          
            $data->nilai_tl_krw = $total_nilai_tl_krw;
            $data->save();

        }
    }
        
    public function detailTL($id)
    {   
        $edit = Level4::where("id", $id)->firstOrFail(); 
        $data = Level3::forModuleUser(auth()->user())->with("rekomendasi.temuan.lhp")->where("id", $edit->id_rekom_satker)->firstOrFail();
        $satker = Satker::find($data->id_satker);
        $idLHP = $edit->id_lhp;
        $disabled = "disabled";
        $flowStatus = Level4::flowStatus($id);
        
        return view('forms.formDetailTL', compact("id", "idLHP", "satker", "edit", "disabled", "data", "flowStatus"));
    }

    public function deleteSetoran($id)
    {
        $item = SetoranTindakLanjut::whereKey($id)
            ->whereIn('id_rekom_satker', Level3::forModuleUser(auth()->user())->select('id'))
            ->firstOrFail();
        request()->attributes->set('audit_ref', Level3::whereKey($item->id_rekom_satker)->value('no_reff_idt'));
        return (int) $item->delete();
    }

}
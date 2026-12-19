<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Entity\UserId;
use App\Entity\Config;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use App\Helpers\GlobalVars;
use DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UtilitasController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = UserId::get(['id', 'email', 'name', 'user_level']);
            return DataTables::of($data)->addIndexColumn()->make(true);
        } 
        return view('grid.gridUserID');
    }
    
    public function form($email = null)
    {
        //dd(bcrypt("satker123"));
        $edit = null;
        if(!empty($email))
        {
            $edit = UserId::where("email", $email)->first();
        }
        return view('forms.formUserID', compact('edit'));
    }

    public function tahunAnggaran(Request $request)
    {
        if ($request->ajax()) {
            $data = Config::all();
            return DataTables::of($data)->addIndexColumn()->make(true);
        } 

        $edit = null;
        if(!empty($request->id))
        {
            $edit = Config::find($request->id);
        }
        return view('grid.gridTahunAnggaran', compact("edit"));
    }

    public function saveTahun(Request $request)
    {     
        $notif = "Data tersimpan!";
        $type = "success";
        $errorException = null;
        $saved = false;

        try
        {
            $accessType = "add_data";
            if(!empty($request->id))
            {
                $accessType = "edit_data";
                $config = Config::find($request->id);            
                $config->modified_date = date("Y-m-d H:i:s");
                $config->modified_user = session("user")->name;
            }
            else{            
                $config = new Config;                
                $config->add_date = date("Y-m-d H:i:s");
                $config->add_user = session("user")->name;
            }
            $config->tahun = $request->tahun;
            $config->save();

            GlobalVars::writeLog($accessType, "config", "tahun", $request->tahun);
        }
        catch(\Exception $e)
        {
            $notif = "Data gagal disimpan";
            $type = "error";
            $errorException = $e->getMessage();
        }
        session()->flash("notif", ["type" => $type, "notification" => $notif, "exception" => $errorException]); 
        return redirect(url('/set-tahun'));
    }

    public function simpanTahunActive(Request $request)
    {     
        $notif = "Data tersimpan!";
        $type = "success";
        $errorException = null;
        
        try
        {           
            $sqlStmt = "UPDATE `config` SET `is_active`=0;";
            DB::statement(DB::raw($sqlStmt)); 
            
            $accessType = "add_data";
            if(!empty($request->id))
            {
                $accessType = "edit_data";
                $config = Config::find($request->id);            
                $config->modified_date = date("Y-m-d H:i:s");
                $config->modified_user = session("user")->name;
            }
            else{            
                $config = new Config;                
                $config->add_date = date("Y-m-d H:i:s");
                $config->add_user = session("user")->name;
            }
            $config->is_active = 1;
            $config->save();

            
            Session::put('config', $config);            
            GlobalVars::writeLog($accessType, "config", "id", $request->id);
        }
        catch(\Exception $e)
        {
            $notif = "Data gagal disimpan";
            $type = "error";
            $errorException = $e->getMessage();
        }
        session()->flash("notif", ["type" => $type, "notification" => $notif, "exception" => $errorException]); 
        return redirect(url('/set-tahun'));
    }

    public function deleteTahunActive(Request $request)
    {
        $notif = "Data berhasil dihapus";
        $type = "success";
        $errorException = null;
        
        GlobalVars::writeLog("delete_data", "config", "id", $request->id);

        try
        {
            $config = Config::where("id", $request->id)->first();
            $config->delete();
        }
        catch(\Exception $e)
        {
            $notif = "Data gagal dihapus";
            $type = "error";
            $errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => $type, "notification" => $notif, "exception" => $errorException]); 
        return redirect(url('/set-tahun'));
    }

    public function checkExist(Request $request)
    {        
        $output = true;        
        $exist = UserId::where("email", $request->email)->first();
        if($exist)
        {
            $output = false;
        }

        if(!empty($request->id))
        {
            $output = true; 
        }

        echo json_encode($output);
    }

    public function save(Request $request)
    {
        $request->validate(['user_level' => 'required|integer|in:1,2,3,4'], [
            'user_level.in' => 'Jenis akun tidak diizinkan.',
        ]);     
        $notif = "Data tersimpan!";
        $type = "success";
        $errorException = null;
        $saved = false;

        try
        {
            $accessType = "add_data";
            if(!empty($request->id))
            {
                $accessType = "edit_data";
                $user = UserId::where("email", $request->id)->first();
            }
            else{            
                $user = new UserId;
                $user->email = $request->email;
            }
            $user->name = $request->name;
            $user->password = bcrypt($request->pass2);
            $user->user_level = $request->user_level;
            if($request->user_level === 3)
            {
                $user->id_direktorat = $request->id_direktorat;
            }
            if($request->user_level !== 2)
            {
                $user->access_type ="full";
            }
            else{
                $user->access_type ="view";
            }
            $user->status = 1;
            $saved = $user->save();

            if(!$saved)
            {
                $notif = "Data failed to save!";
                $type = "warning";
            }            
            
            GlobalVars::writeLog($accessType, "users", "email", $request->email);
        }
        catch(\Exception $e)
        {
            $notif = "Data gagal disimpan";
            $type = "error";
            $errorException = $e->getMessage();
        }
        session()->flash("notif", ["type" => $type, "notification" => $notif, "exception" => $errorException]); 
        return redirect(url('/utilitas-user-form'));
    } 

    public function delete($id = null)
    {
        $notif = "Data berhasil dihapus";
        $type = "success";
        $errorException = null;
        
        GlobalVars::writeLog("delete_data", "users", "email", $id);

        try
        {
            $user = UserId::where("email", $id)->first();
            $user->delete();
        }
        catch(\Exception $e)
        {
            $notif = "Data gagal dihapus";
            $type = "error";
            $errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => $type, "notification" => $notif, "exception" => $errorException]); 
        return redirect(url('/utilitas-user'));
    }

    public function gantiPassword()    {
    
        return view('forms.formGanPass');
    }

    public function savePassword(Request $request)
    {     
        $notif = "Password telah diupdate!";
        $type = "success";
        $saved = false;
        $errorException = null;

        try
        {
            $user = UserId::where("email", session('user')->email)->first();      
            $user->password = bcrypt($request->pass2);
            $saved = $user->save();
    
            $userGet = UserId::where("email", session('user')->email)->first();  
            Session::put('user', $userGet);

            if(!$saved)
            {
                $notif = "Data failed to save!";
                $type = "warning";
            }           
            GlobalVars::writeLog("change_password", "users", "email", session('user')->email); 
        }
        catch(\Exception $e)
        {
            $notif = "Data gagal disimpan";
            $type = "error";
            $errorException = $e->getMessage();
        }
        session()->flash("notif", ["type" => $type, "notification" => $notif, "exception" => $errorException]); 
        return redirect(url('/utilitas-user-ganpass'));
    } 

    public function BackupDB()    {
    
        return view('forms.formBackupDB');
    }


    public function BackupDBAction()
    {

        $notif = "Password telah diupdate!";
        $type = "success";
        $saved = false;
        $errorException = null;

        try
        {
            
            $filename = "backup-" . Carbon::now()->format('Y-m-d_H_i') . ".sql";
    
            $command = "mysqldump --user=" . env('DB_USERNAME') ." --password=" . env('DB_PASSWORD') . " --host=" . env('DB_HOST') . " " . env('DB_DATABASE') . " > " . storage_path() . "/app/backup/" . $filename;
    
            //dd($command);
            $returnVar = NULL;
            $output  = NULL;

            //return view('forms.formBackupDB');
    
            exec($command, $output, $returnVar);
            return response()->download(storage_path('app/backup/'.$filename));
            //echo asset('storage/app/backup/'.$filename);
            //return redirect(storage_path() . "/app/backup/" . $filename);
    
            //echo "<script>window.open('".storage_path() . "/app/backup/" . $filename."')<script>";
            
        }
        catch(\Exception $e)
        {
            $notif = "Data gagal disimpan";
            $type = "error";
            $errorException = $e->getMessage();
        }

        session()->flash("notif", ["type" => $type, "notification" => $notif, "exception" => $errorException]); 
        //return redirect(url('/'));
    }
}

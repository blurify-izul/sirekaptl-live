<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Session;
use App\Entity\Config;
use App\Entity\Unor;
use App\Entity\ITJEN;
use App\Helpers\GlobalVars;
use Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        return $this->authenticate($request);
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
            'captcha' => ['required', 'string', 'regex:/\A[A-Za-z0-9]{6}\z/'],
        ], [
            'captcha.required' => 'Masukkan kode CAPTCHA.',
            'captcha.regex' => 'Masukkan enam karakter huruf atau angka.',
        ]);

        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            $this->sendLockoutResponse($request);
        }

        if (!captcha_check($request->input('captcha'))) {
            throw ValidationException::withMessages([
                'captcha' => 'Kode CAPTCHA salah atau kedaluwarsa. Masukkan kode baru.',
            ]);
        }        

        $credentials = $request->only('email', 'password');

        // Level 5 (Satker) tidak lagi dapat memulai sesi.
        $credentials['user_level'] = static function ($query) {
            $query->where('user_level', '<>', 5);
        };

        $credentials['status'] = 1;
        if (Auth::attempt($credentials)) {
            $this->clearLoginAttempts($request);
            $user = Auth::User();
            $config = Config::find(1);           
            
            Session::put('user', $user);
            Session::put('config', $config);
            Session::put('source', $request->input('source_from', 'web'));

            if((int) $user->user_level === 4)
            {
                $itjen = ITJEN::find($user->id_itjen);
                Session::put('itjen_login', $itjen);

                $unor_in = array();
                $unor = Unor::where("id_itjen", $itjen->id)->get();
                $x = -1;
                foreach($unor as $item)
                {
                    $x++;
                    $unor_in[$x] = $item->id;
                }
                Session::put('unor_in', $unor_in);
            }

            if((int) $user->user_level === 3)
            {
                $uki = Unor::find($user->id_uki);
                Session::put('uki_login', $uki);
            }

            if((int) $user->user_level === 2)
            {
                $unor = Unor::find($user->id_unor);
                Session::put('unor_login', $unor);
            }

            GlobalVars::writeLog("login", null,null,null);
            session()->flash("notif", ["type" => "info", "notification" => "Selamat datang, ".$user->name]);            

            return redirect()->intended('home');
            
        }
        else{
            $this->incrementLoginAttempts($request);
            // Only disclose inactive UKI status after verifying the supplied password.
            if (Auth::validate(array_merge($credentials, ['user_level' => 3, 'status' => 0]))) {
                return redirect('login')->with('error', 'Akun UKI Anda tidak aktif. Silakan hubungi administrator.');
            }
            $tryTimes = $request->try_times + 1;
            session()->flash("loginTry", $tryTimes);
            if($request->input('source_from', 'web') === 'web')
            {
                return redirect('login')->with('error', 'Email atau kata sandi salah. Silakan coba lagi.');
            }
            else{
                return redirect()->intended('mobile/login');
            }            
        }
        
        return redirect('login')->with('error', 'Email atau kata sandi salah. Silakan coba lagi.');
    }

    public function logout(Request $request)
    {
        $redirect = "login";
        if(session("source") === "mobile"){
            $redirect = "mobile/login";
        }        
        GlobalVars::writeLog("logout", null,null,null);
        Auth::logout(); 
        request()->session()->invalidate(); 
        request()->session()->regenerateToken();
         
        return redirect($redirect);
    }

    public function reloadCaptcha()
    {
        return response()->json(['captcha'=> captcha_img()]);
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }
}

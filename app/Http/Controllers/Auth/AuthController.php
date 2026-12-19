<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use Auth;
use Hash;

class AuthController extends Controller
{
    public function register()
    {

      return view('auth.register');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('simonti/home');
    }

    public function authenticate(Request $request)
    {
        
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect('/simonti/')->intended('home');
        }

        return redirect('login')->with('error', 'Oppes! You have entered invalid credentials');
    }

    public function loginAction(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            if($request->source_from === "web")
            {
                return redirect('/simonti/')->intended('home');
            }
            else{
                return redirect('/simonti/')->intended('mobile/home');
            }
        }

        return redirect('login')->with('error', 'Oppes! You have entered invalid credentials');
    }

    

    public function logout() {
        //dd("ss");
        $redirect = "login";
        if(session("source") === "mobile"){
            $redirect = "mobile/login";
        }

        Auth::logout();
        return redirect($redirect);
    }

    public function home()
    {
      return view('home');
    }

    
}

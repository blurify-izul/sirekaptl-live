<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CaptchaController extends Controller
{
    public function index()
    {
        return view('captcha-test');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'g-recaptcha-response' => 'required|string',
        ], [
            'g-recaptcha-response.required' =>
                "Silakan centang I'm not a robot terlebih dahulu.",
        ]);

        $response = Http::asForm()
            ->timeout(10)
            ->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $request->input('g-recaptcha-response'),
            ]);

        if (!$response->successful()) {
            return back()->withErrors([
                'captcha' => 'Tidak dapat menghubungi server CAPTCHA.',
            ]);
        }

        if (!$response->json('success')) {
            return back()->withErrors([
                'captcha' => 'Verifikasi CAPTCHA gagal. Silakan coba lagi.',
            ]);
        }

        return back()->with('success', 'CAPTCHA berhasil diverifikasi!');
    }
}

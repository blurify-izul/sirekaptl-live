<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SplpService
{
    protected $tokenUrl;
    protected $basicAuth;
    protected $apiUrl;

    public function __construct()
    {
        $this->tokenUrl = env('SPLP_TOKEN_URL');
        $this->basicAuth = env('SPLP_CLIENT_BASIC');
        $this->apiUrl = env('SPLP_API_URL');
    }

    public function getToken()
    {
        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => $this->basicAuth,
            ])
            ->post($this->tokenUrl, [
                'grant_type' => 'client_credentials',
            ]);

        if ($response->successful()) {
            return $response->json()['access_token'];
        }

        throw new \Exception('Gagal ambil token SPLP: ' . $response->body());
    }

    public function getUnitPegawai($nip)
    {
        $token = $this->getToken();

        $response = Http::withToken($token)
            ->get("{$this->apiUrl}/unit-pegawai/1.0.0", [
                'filter' => "nipbaru={$nip}",
            ]);

        return $response->json();
    }

    public function getDataPegawai($nip)
    {
        $token = $this->getToken();

        $response = Http::withToken($token)
            ->get("{$this->apiUrl}/data-pegawai/1.0.0", [
                'nip' => $nip,
            ]);

        return $response->json();
    }
}

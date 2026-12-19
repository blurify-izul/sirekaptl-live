<?php

namespace App\Http\Controllers;

use App\Services\SplpService;

class SplpController extends Controller
{
    protected $splp;

    public function __construct(SplpService $splp)
    {
        $this->splp = $splp;
    }

    public function unitPegawai($nip)
    {
        $data = $this->splp->getUnitPegawai($nip);
        return response()->json($data);
    }

    public function dataPegawai($nip)
    {
        $data = $this->splp->getDataPegawai($nip);
        return response()->json($data);
    }
}

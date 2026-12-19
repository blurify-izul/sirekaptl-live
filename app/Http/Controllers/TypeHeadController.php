<?php

namespace App\Http\Controllers;

use App\Entity\Level0;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TypeHeadController extends Controller
{
    public static $notif;
    public static $type;
    public static $errorException;

    public function NomorLHPSearch(Request $request)
    {
          $query = $request->get('query');
          $filterResult = Level0::select(DB::raw("nomor_lhp"))
                        ->where(function($q) use ($query){
                            $q->where('nomor_lhp',  'LIKE', "%".$query."%");
                        })->pluck('nomor_lhp');
          
          return response()->json($filterResult);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Support\Facades\DB;

class RumahSakitController extends Controller
{
    public static function getAll(){
        $data = DB::table('pasien')->get();


        return response()->json($data);
    }

    public function destroy($id)
    {
        $deleted = Pasien::destroy($id);

        return response()->json([
            'success' => $deleted ? true : false
        ]);
    }


}

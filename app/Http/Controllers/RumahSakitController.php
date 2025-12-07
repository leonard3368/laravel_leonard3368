<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Support\Facades\DB;

class RumahSakitController extends Controller
{
    public static function getAll(){
        $data = DB::table('rumahsakit')->get();


        return response()->json($data);
    }

    public function destroy($id)
    {
        $deleted = RumahSakit::destroy($id);

        return response()->json([
            'success' => $deleted ? true : false
        ]);
    }


}

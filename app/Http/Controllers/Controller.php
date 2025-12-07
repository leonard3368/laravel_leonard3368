<?php

namespace App\Http\Controllers;

use App\Models\User;

abstract class Controller
{
    public function userLogin(Request $request){
        dd($request);

        $username = $request->$input('username');
        $password = $request->$input('password');

        $user = User::where('username', $username)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        if (Hash::check($password, $user->password)) {
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'user' => $user
            ]);
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid password'], 401);
        }
    }
}

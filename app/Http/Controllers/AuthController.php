<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Cari user berdasarkan email yang diinput
        $user = DB::table('users')->where('email', $request->email)->first();

        // 2. Jika user ketemu, cek apakah passwordnya cocok dengan Hash di database
        if ($user && Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'success',
                'message' => 'Login berhasil',
                'data' => [
                    'name' => $user->name,
                    'role' => $user->role,
                    'store_id' => $user->store_id
                ]
            ]);
        }

        // 3. Jika gagal
        return response()->json([
            'status' => 'error',
            'message' => 'Email atau Password salah!'
        ], 401);
    }
}
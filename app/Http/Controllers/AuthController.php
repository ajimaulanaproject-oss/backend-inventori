<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; // Untuk membuat teks acak (Token)

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // 2. Cek apakah user ada DAN password cocok dengan enkripsi
        if ($user && Hash::check($request->password, $user->password)) {

            // 3. Buatkan Token acak sepanjang 40 karakter
            $token = Str::random(40);

            // 4. Simpan token tersebut ke database
            $user->update(['api_token' => $token]);

            return response()->json([
                'status' => 'success',
                'message' => 'Login berhasil!',
                'data' => [
                    'user' => $user,
                    'token' => $token
                ]
            ]);
        }

        // Jika email/password salah
        return response()->json([
            'status' => 'error',
            'message' => 'Email atau Password salah!'
        ], 401);
    }
}
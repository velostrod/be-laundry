<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;



class AuthController extends Controller
{
    // tidak ada method get hanya post di api
    public function login(request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|min:6'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'validation Erorr',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = User::where('email', $request->email)->first();
            // kalo pake get() semua budi di tabel db keluar semua
            // tampilin data di tabel user dimana email yg user input ada di tabel satu data aja
            if (!$user || !Hash::check($request->password, $user->password)) {
                // kalo user engga ada atau user input password sesuai dengan passwordnya
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Credential',
                ], 401); //unauthorized
            }
            $user->tokens()->delete();

            $token = $user->createToken('api-token')->plainTextToken;
            return response()->json([
                'success' => true,
                'message' => 'Login Success',
                'token' => $token,
                'data' => $user,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'false',
                'message' => 'Internal server error!',
                'error' => $th->getMessage()
            ]);
        }
    }
}

// 200 berhasil
// 400 bad request
// 500 internal server error

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register (Request $request) {
        // 1. setup validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8'
        ]);
        // 2. cek validator
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        // 3. create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);
        // 4. cek keberhasilan
        if ($user) {
            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user
            ], 201);
        }
        // 5. cek gagal
        return response()->json([
            'success' => false,
            'message' => 'User creation failed'
        ], 409);
    }

    public function login (Request $request) {
        // 1. setup validator
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
        // 2. cek validator
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        // 3. get kredensial dari request
        $credentials = $request->only('email', 'password');

        // 4. login berhasil
        if (!$token = auth()->guard('api')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        // 5. login berhasil, buat token
        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'user' => auth()->guard('api')->user(),
            'token' => $token
        ], 200);
    }

    public function logout (Request $request) {
        // try catch
        // 1. invalidate token
        // 2. cek keberhasilan
        // catch
        // 1. cek isfailed
        try {
            JWTAuth::invalidate(JWTAuth::getToken());

            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout gagal',
            ], 500);
        }
    }
}

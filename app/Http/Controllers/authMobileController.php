<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class authMobileController extends Controller
{
   public function store(LoginRequest $request)
    {
        try {
            $request->authenticate();

            $user = User::where('username', $request->username)
            ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Username atau password salah'
                ], 401);
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil',
                'must_change_password' => \App\Http\Middleware\EnsurePasswordChanged::masihBawaan($user),
                'data' => [
                    'login_id' => $user->uuid,
                    'user_code' => $user->username,
                    'user_name' => $user->name,
                    'emp_gid' => $user->Emp_GID,
                    'avatar' => 'Avatar.png',
                    'token' => $user->createToken('mobile')->plainTextToken,
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah'
            ], 401);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }
    public function UbahPassword(Request $request){
        $data = $request->user();
        if (!$data || ($request->filled('username') && $request->username !== $data->username)) {
            return response()->json([
                'code' => 401,
                'message' => 'Tidak terautentikasi',
            ], 401);
        }
        if(!Hash::check($request->old_password, $data->password)){
            return response()->json([
                'code'=>400,
                'message'=>"Password Lama tidak cocok",
            ],400);
        }
        if($request->new_password !== $request->conf_password){
            return response()->json([
                'code'=>400,
                'message'=>"Konfirmasi password gagal, data tidak cocok",
            ],400);
        }
        if($request->new_password =="" || $request->conf_password ==""){
            return response()->json([
                'code'=>400,
                'message'=>"Data harus diisi",
            ],400);
        }

        if(strlen($request->new_password) < 8){
            return response()->json([
                'code'=>400,
                'message'=>"Password baru minimal 8 karakter",
            ],400);
        }

        $user = User::where('uuid', $data->uuid)->update([
            'password' => Hash::make($request->new_password),
        ]);
        return response()->json([
            'code'=>200,
            'message'=>"Berhasil",
        ],200);
        return $data;
    }
}

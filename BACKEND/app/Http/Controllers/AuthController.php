<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        $data = $request->validate([
            'name'=>'string|required',
            'email'=>'email|required|unique:users,email',
            'password'=>'string|required|min:6',
        ]);
        $user = User::create($data);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'=>'success',
            'message'=>'Register successful',
            'data'=>array_merge($user->toArray(), ['token'=>$token]),
        ], 201);
    }
    public function login(Request $request){
        $data = $request->validate([
            'email'=>'email|required|exists:users,email',
            'password'=>'string|required|min:6',
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user||!Hash::check( $request->password, $user->password)){
            return response()->json([
                'status'=>'error',
                'message'=>'Login failed. Email or username incorrect',
            ], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'=>'success',
            'message'=>'Register successful',
            'data'=> array_merge($user->toArray(), ['token'=>$token]),
        ], 200);
    }
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status'=>'success',
            'message'=>'Logout successful'
        ], 200);
    }
}

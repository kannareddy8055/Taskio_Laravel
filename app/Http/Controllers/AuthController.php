<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request){
        $validator = Validator::make($request->all(), [
            "name" => 'required|string|max:100',
            "email"=>'required|string|email|max:200|unique:users',
            "password"=>'required|string|min:8',
        ]);
        if($validator->fails()){
            return response()->json($validator->errors(), 422);
        }
        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
        ]);

        return response()->json([
            "message" => "User registered successfully",
            "user" => $user,
        ], 201);

    }

    public function login(Request $request){
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json(["message" => "Unauthorized Credentials"], 401);
        }

        $user = $request->user();
        $token = $user->createToken('auth_token')->plainTextToken;
        
        return response()->json([
            'access_token' => $token,
            'user_id' => $user->id,
            'token_type' => 'Bearer',
            'user_type' => $user->user_type,
        ])->withCookie(cookie('auth_token', $token, 60*24));

    }

}

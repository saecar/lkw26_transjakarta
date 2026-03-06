<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request) {
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required'
        ]);

        if($validator -> fails()){
            return response()->json(['message' => 'invalid field'], 422);
        }

        $user = User::create(['username' => $request->username, 'password' => Hash::make($request -> password)]);

        // if (!$user || !Hash::check($request->password, $user -> password)){
        //     return response()->json(['message' => 'invalid login'], 401);
        // }

        $token = $user -> createToken('auth.token')->plainTextToken;

        return response()->json(['token' => $token], 200);
    }

    public function logout(Request $request){
        $request -> user()->currentAccessToken()->delete();
        return response()->json(['message' => 'forbidden'], 403);
    }
}

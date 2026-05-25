<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), 'Validation Failed', 422);
        }

        $credentials = $request->only(['email', 'password']);

        $token = Auth::guard('api')->attempt($credentials);

        if (!$token) {
            return $this->error([], "Invalid Credentials", 401);
        }

        return $this->success([
            'token' => $token,
            'type'  => 'Bearer'
        ], "Logged in successfully");
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Wallet;

 

class AuthController extends Controller
{
public function register (AuthRegisterRequest $request)
{
 $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
         ]);


    $token = $user->createToken('auth_token');

    Wallet::create([
        'coins' => 1000,
        'user_id' => $user->id,
    ]
    );

    return response()->json(['token' => $token->plainTextToken], 201);
}

public function login (AuthLoginRequest $request)
{
 $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['Указанные данные неверны.'],
        ]);
    }

    $token = $user->createToken('default');

    return response()->json(['token' => $token->plainTextToken], 200);
}
}

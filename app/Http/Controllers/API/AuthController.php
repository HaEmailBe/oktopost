<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function login(AuthRequest $request): JsonResponse
    {
        $request->validated();

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid credentials'], Response::HTTP_UNAUTHORIZED);
        }

        $token = Auth::user()->createToken('auth_token')->accessToken;

        return response()->json([
            'user'         => new UserResource(Auth::user()),
            'access_token' => $token,
            'token_type'   => 'Bearer',
        ]);
    }
}

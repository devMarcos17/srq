<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{

    public function __construct(private UserService $userService)
    {
        $this->userService = new UserService();
    }
    public function registerUser(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:7',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only([
            'name',
            'email',
            'password',
        ]);

        $user = $this->userService->registerUser($data);
        if ($user) {
            return response()->json(['message' => 'created with sucess'], 201);
        }
        return response()->json(['message' => 'error to create'], 422);
    }
    public function login(): JsonResponse
    {
        $credentials = request(['email', 'password']);

        /** @var string|false $token */
        $token = Auth::guard('api')->attempt($credentials);

        if (!$token) {
            return response()->json([
                'erro' => 'Invalid credentials'
            ], 401);
        }

        $user = Auth::guard('api')->user();

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => JWTAuth::factory()->getTTL() * 60,
            'role'         => $user ? $user->role : null,
        ]);
    }

    public function me(): JsonResponse
    {
        return response()->json(Auth::user());
    }

    public function logout(): JsonResponse
    {
        Auth::guard()->logout();

        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }

    public function refresh(): JsonResponse
    {
        /** @var mixed $auth */
        $auth = Auth::guard();

        return $this->respondWithToken($auth->refresh());
    }

    public function respondWithToken(mixed $token): JsonResponse
    {
        /** @var mixed $auth */
        $auth = Auth::guard();

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $auth->factory()->getTTL() * 60,
        ]);
    }
}

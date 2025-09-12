<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Http\Requests\LoginRequest;
use App\Http\Services\AuthService;

class AuthController extends Controller
{
    //
    public function __construct(protected AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLoginForm()
    {
       return view('auth.login'); 
    }
    public function login(LoginRequest $request)
    {
        $token = $this->authService->login($request->username, $request->password);

        if (!$token) {
        return redirect()->back()->with('login_error', 'Invalid credentials');
        }

        // Set token trong cookie HttpOnly
        return redirect('/surveys/index')
            ->cookie('jwt_token', $token, 60 * 24, null, null, false, true);
    }
    
    public function logout(){

        $this->authService->logout();

        return redirect('/auth/login')
            ->cookie('jwt_token', '', -1, null, null, false, true);
    }

    public function me(): JsonResponse
    {
        $user = $this->authService->me();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        return response()->json($user);
    }

}

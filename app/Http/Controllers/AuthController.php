<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Services\JwtTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request, JwtTokenService $tokens): Response
    {
        $credentials = $request->validated();
        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->withInput();
        }

        $token = $tokens->issue($user);
        $cookie = cookie('access_token', $token, (int) config('jwt.ttl'), '/', null, $request->isSecure(), true, false, 'lax');

        if ($request->expectsJson()) {
            return new JsonResponse([
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => (int) config('jwt.ttl') * 60,
                'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email],
            ])->withCookie($cookie);
        }

        return to_route('dashboard')->withCookie($cookie);
    }

    public function logout(): RedirectResponse
    {
        return to_route('login')->withCookie(Cookie::forget('access_token'));
    }
}

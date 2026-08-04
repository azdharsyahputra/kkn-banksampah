<?php

use App\Models\User;
use App\Services\JwtTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a valid login returns a JWT and authenticates the web redirect', function () {
    $user = User::query()->first();

    $this->postJson(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertSuccessful()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertCookie('access_token');
});

test('invalid credentials are rejected', function () {
    $user = User::query()->first();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');
});

test('protected routes require a valid JWT', function () {
    $this->withCookie('access_token', '')
        ->get(route('dashboard'))
        ->assertRedirect(route('login'));

    $this->withCookie('access_token', '')
        ->getJson(route('dashboard'))
        ->assertUnauthorized();
});

test('a JWT resolves back to its user', function () {
    $user = User::query()->first();
    $token = app(JwtTokenService::class)->issue($user);

    expect(app(JwtTokenService::class)->userFromToken($token)?->is($user))->toBeTrue();
});

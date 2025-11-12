<?php

namespace Tests;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;

trait AuthenticatesUsers
{
    use RefreshDatabase;

    public function createAuthenticatedUser()
    {
        $user = Usuario::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    protected function withAuthHeader($token = null)
    {
        if (!$token) {
            $auth = $this->createAuthenticatedUser();
            $token = $auth['token'];
        }

        return [
            'Authorization' => 'Bearer ' . $token
        ];
    }
}
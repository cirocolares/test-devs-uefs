<?php

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('cadastro de usuario', function () {
    $response = $this->postJson('/api/auth/register', [
        'nome' => 'Test Usuario',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'data_nascimento' => '1990-01-01'
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'usuario' => ['id', 'nome', 'email'],
            'token'
        ]);

    $this->assertDatabaseHas('usuarios', [
        'email' => 'test@example.com'
    ]);
});

test('login de usuario', function () {
    $usuario = Usuario::factory()->create([
        'email' => 'test@example.com',
        'password' => Hash::make('password')
    ]);

    $response = $this->postJson('/api/auth/login', [
        'email' => 'test@example.com',
        'password' => 'password'
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'usuario' => ['id', 'nome', 'email'],
            'token'
        ]);
});

test('logout de usuario', function () {
    $usuario = Usuario::factory()->create();
    $token = $usuario->createToken('test')->plainTextToken;

    $response = $this->postJson('/api/auth/logout', [], [
        'Authorization' => 'Bearer ' . $token
    ]);

    $response->assertStatus(200)
        ->assertJson(['message' => 'Logout realizado com sucesso']);
});

test('valida autenticacao de usuario', function () {
    $response = $this->getJson('/api/auth/me');

    $response->assertStatus(401);
});
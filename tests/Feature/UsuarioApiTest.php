<?php

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\AuthenticatesUsers;

uses(RefreshDatabase::class, AuthenticatesUsers::class);

test('listar todos os usuarios', function () {
    $auth = $this->createAuthenticatedUser();
    Usuario::factory()->count(3)->create();

    $response = $this->getJson('/api/usuarios', $this->withAuthHeader($auth['token']));

    $response->assertStatus(200)
        ->assertJsonCount(4)
        ->assertJsonStructure([
            '*' => [
                'id',
                'nome',
                'email',
                'data_nascimento',
                'created_at',
                'updated_at'
            ]
        ]);
});

test('criar um usuario', function () {
    $auth = $this->createAuthenticatedUser();
    $usuarioData = [
        'nome' => 'João Silva',
        'email' => 'joao@email.com',
        'data_nascimento' => '1990-05-15'
    ];

    $response = $this->postJson('/api/usuarios', $usuarioData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(201)
        ->assertJsonStructure([
            'id',
            'nome',
            'email',
            'data_nascimento',
            'created_at',
            'updated_at'
        ])
        ->assertJson([
            'nome' => 'João Silva',
            'email' => 'joao@email.com'
        ]);

    $this->assertDatabaseHas('usuarios', [
        'email' => 'joao@email.com'
    ]);
});

test('validar campos obrigatorios ao criar usuario', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->postJson('/api/usuarios', [], $this->withAuthHeader($auth['token']));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['nome', 'email', 'data_nascimento']);
});

test('validar formatacao de email ao criar usuario', function () {
    $auth = $this->createAuthenticatedUser();
    $usuarioData = [
        'nome' => 'João Silva',
        'email' => 'email-invalido',
        'data_nascimento' => '1990-05-15'
    ];

    $response = $this->postJson('/api/usuarios', $usuarioData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('validar email existente ao criar usuario', function () {
    $auth = $this->createAuthenticatedUser();
    Usuario::factory()->create(['email' => 'joao@email.com']);

    $usuarioData = [
        'nome' => 'João Silva',
        'email' => 'joao@email.com',
        'data_nascimento' => '1990-05-15'
    ];

    $response = $this->postJson('/api/usuarios', $usuarioData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('obter um usuario especifico', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();

    $response = $this->getJson("/api/usuarios/{$usuario->id}", $this->withAuthHeader($auth['token']));

    $response->assertStatus(200)
        ->assertJson([
            'id' => $usuario->id,
            'nome' => $usuario->nome,
            'email' => $usuario->email
        ]);
});

test('retornar 404 ao consultar um usuario inexistente', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->getJson('/api/usuarios/999', $this->withAuthHeader($auth['token']));

    $response->assertStatus(404);
});

test('atualizar usuario', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();

    $updateData = [
        'nome' => 'Nome Atualizado',
        'email' => 'novo@email.com',
        'data_nascimento' => '1985-10-20'
    ];

    $response = $this->putJson("/api/usuarios/{$usuario->id}", $updateData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(200)
        ->assertJson([
            'nome' => 'Nome Atualizado',
            'email' => 'novo@email.com'
        ]);

    $this->assertDatabaseHas('usuarios', [
        'id' => $usuario->id,
        'nome' => 'Nome Atualizado',
        'email' => 'novo@email.com'
    ]);
});

test('validar email existente ao atualizar usuario', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario1 = Usuario::factory()->create(['email' => 'usuario1@email.com']);
    $usuario2 = Usuario::factory()->create(['email' => 'usuario2@email.com']);

    $updateData = [
        'email' => 'usuario1@email.com'
    ];

    $response = $this->putJson("/api/usuarios/{$usuario2->id}", $updateData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('deletar usuario', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();

    $response = $this->deleteJson("/api/usuarios/{$usuario->id}", [], $this->withAuthHeader($auth['token']));

    $response->assertStatus(204);

    $this->assertDatabaseMissing('usuarios', [
        'id' => $usuario->id
    ]);
});
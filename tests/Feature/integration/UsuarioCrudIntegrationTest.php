<?php

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\AuthenticatesUsers;

uses(RefreshDatabase::class, AuthenticatesUsers::class);

test('crud completo de usuario', function () {
    $auth = $this->createAuthenticatedUser();
    // Cadastrar
    $usuarioData = [
        'nome' => 'João Silva',
        'email' => 'joao@email.com',
        'data_nascimento' => '1990-05-15'
    ];

    $createResponse = $this->postJson('/api/usuarios', $usuarioData, $this->withAuthHeader($auth['token']));
    $createResponse->assertStatus(201);
    $usuarioId = $createResponse->json('id');

    // Obter todos os usuários
    $listResponse = $this->getJson('/api/usuarios', $this->withAuthHeader($auth['token']));
    $listResponse->assertStatus(200)
        ->assertJsonFragment(['email' => 'joao@email.com']);

    // Obter usuário
    $showResponse = $this->getJson("/api/usuarios/{$usuarioId}", $this->withAuthHeader($auth['token']));
    $showResponse->assertStatus(200)
        ->assertJson([
            'id' => $usuarioId,
            'nome' => 'João Silva',
            'email' => 'joao@email.com'
        ]);

    // Atualizar
    $updateData = [
        'nome' => 'João Silva Atualizado',
        'email' => 'joao.atualizado@email.com'
    ];

    $updateResponse = $this->putJson("/api/usuarios/{$usuarioId}", $updateData, $this->withAuthHeader($auth['token']));
    $updateResponse->assertStatus(200)
        ->assertJson([
            'nome' => 'João Silva Atualizado',
            'email' => 'joao.atualizado@email.com'
        ]);

    // Deletar
    $deleteResponse = $this->deleteJson("/api/usuarios/{$usuarioId}", $this->withAuthHeader($auth['token']));
    $deleteResponse->assertStatus(204);

    $this->assertDatabaseMissing('usuarios', ['id' => $usuarioId]);
});

test('regras de validacao de usuario', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->postJson('/api/usuarios', [], $this->withAuthHeader($auth['token']));
    $response->assertStatus(422)
        ->assertJsonValidationErrors(['nome', 'email', 'data_nascimento']);

    Usuario::factory()->create(['email' => 'existente@email.com']);
    
    $response = $this->postJson('/api/usuarios', [
        'nome' => 'Teste',
        'email' => 'existente@email.com',
        'data_nascimento' => '2000-01-01'
    ], $this->withAuthHeader($auth['token']));
    
    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('usuario nao encontrado', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->getJson('/api/usuarios/9999', $this->withAuthHeader($auth['token']));
    $response->assertStatus(404);
});
<?php

use App\Models\Usuario;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\AuthenticatesUsers;

uses(RefreshDatabase::class, AuthenticatesUsers::class);

test('crud completo de post', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();
    $tags = Tag::factory()->count(2)->create();

    // Cadastrar
    $postData = [
        'id_usuario' => $usuario->id,
        'data' => '2024-01-15',
        'conteudo' => 'Conteúdo do post de teste',
        'tags' => $tags->pluck('id')->toArray()
    ];

    $createResponse = $this->postJson('/api/posts', $postData, $this->withAuthHeader($auth['token']));
    $createResponse->assertStatus(201);
    $postId = $createResponse->json('id');

    // Obter todos os posts
    $listResponse = $this->getJson('/api/posts', $this->withAuthHeader($auth['token']));
    $listResponse->assertStatus(200)
        ->assertJsonFragment(['conteudo' => 'Conteúdo do post de teste']);

    // Obter post
    $showResponse = $this->getJson("/api/posts/{$postId}", $this->withAuthHeader($auth['token']));
    $showResponse->assertStatus(200)
        ->assertJson([
            'id' => $postId,
            'conteudo' => 'Conteúdo do post de teste',
            'id_usuario' => $usuario->id
        ])
        ->assertJsonCount(2, 'tags');

    // Atualizar
    $newTags = Tag::factory()->count(1)->create();
    $updateData = [
        'conteudo' => 'Conteúdo atualizado',
        'tags' => $newTags->pluck('id')->toArray()
    ];

    $updateResponse = $this->putJson("/api/posts/{$postId}", $updateData, $this->withAuthHeader($auth['token']));
    $updateResponse->assertStatus(200)
        ->assertJson([
            'conteudo' => 'Conteúdo atualizado'
        ])
        ->assertJsonCount(1, 'tags');

    // Deletar
    $deleteResponse = $this->deleteJson("/api/posts/{$postId}", $this->withAuthHeader($auth['token']));
    $deleteResponse->assertStatus(204);

    $this->assertDatabaseMissing('posts', ['id' => $postId]);
});

test('regras de validacao de post', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();

    $response = $this->postJson('/api/posts', [], $this->withAuthHeader($auth['token']));
    $response->assertStatus(422)
        ->assertJsonValidationErrors(['id_usuario', 'data', 'conteudo']);

    $response = $this->postJson('/api/posts', [
        'id_usuario' => 9999,
        'data' => '2024-01-15',
        'conteudo' => 'Teste'
    ], $this->withAuthHeader($auth['token']));
    $response->assertStatus(422)
        ->assertJsonValidationErrors(['id_usuario']);
});

test('post nao encontrado', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->getJson('/api/posts/9999', $this->withAuthHeader($auth['token']));
    $response->assertStatus(404);
});
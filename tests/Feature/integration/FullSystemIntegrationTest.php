<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\AuthenticatesUsers;

uses(RefreshDatabase::class, AuthenticatesUsers::class);

test('fluxo com usuarios, posts e tags', function () {
    $auth = $this->createAuthenticatedUser();
    // Cadastra Usuario
    $userResponse = $this->postJson('/api/usuarios', [
        'nome' => 'Maria Silva',
        'email' => 'maria@email.com',
        'data_nascimento' => '1985-08-20'
    ], $this->withAuthHeader($auth['token']));
    $userResponse->assertStatus(201);
    $userId = $userResponse->json('id');

    // Cadastra Tag
    $tag1Response = $this->postJson('/api/tags', ['titulo' => 'PHP'], $this->withAuthHeader($auth['token']));
    $tag1Response->assertStatus(201);
    $tag1Id = $tag1Response->json('id');

    $tag2Response = $this->postJson('/api/tags', ['titulo' => 'Laravel'], $this->withAuthHeader($auth['token']));
    $tag2Response->assertStatus(201);
    $tag2Id = $tag2Response->json('id');

    // Cadastra post com tags
    $postResponse = $this->postJson('/api/posts', [
        'id_usuario' => $userId,
        'data' => '2024-01-20',
        'conteudo' => 'Post sobre PHP e Laravel',
        'tags' => [$tag1Id, $tag2Id]
    ], $this->withAuthHeader($auth['token']));
    $postResponse->assertStatus(201);
    $postId = $postResponse->json('id');

    // Verifica relacionamentos
    $postShowResponse = $this->getJson("/api/posts/{$postId}", $this->withAuthHeader($auth['token']));
    $postShowResponse->assertStatus(200)
        ->assertJsonCount(2, 'tags')
        ->assertJsonFragment(['titulo' => 'PHP'])
        ->assertJsonFragment(['titulo' => 'Laravel']);

    // Lista todos
    $this->getJson('/api/usuarios')->assertStatus(200);
    $this->getJson('/api/posts')->assertStatus(200);
    $this->getJson('/api/tags')->assertStatus(200);

    // Deleta todos
    $this->deleteJson("/api/posts/{$postId}")->assertStatus(204);
    $this->deleteJson("/api/usuarios/{$userId}")->assertStatus(204);
    $this->deleteJson("/api/tags/{$tag1Id}")->assertStatus(204);
    $this->deleteJson("/api/tags/{$tag2Id}")->assertStatus(204);
});
<?php

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\AuthenticatesUsers;

uses(RefreshDatabase::class, AuthenticatesUsers::class);

test('crud completo de tag', function () {
    $auth = $this->createAuthenticatedUser();
    // Cadastrar
    $tagData = [
        'titulo' => 'Tag de Teste'
    ];

    $createResponse = $this->postJson('/api/tags', $tagData, $this->withAuthHeader($auth['token']));
    $createResponse->assertStatus(201);
    $tagId = $createResponse->json('id');

    // Obter todas as tags
    $listResponse = $this->getJson('/api/tags', $this->withAuthHeader($auth['token']));
    $listResponse->assertStatus(200)
        ->assertJsonFragment(['titulo' => 'Tag de Teste']);

    // Obter tag
    $showResponse = $this->getJson("/api/tags/{$tagId}", $this->withAuthHeader($auth['token']));
    $showResponse->assertStatus(200)
        ->assertJson([
            'id' => $tagId,
            'titulo' => 'Tag de Teste'
        ]);

    // Atualizar
    $updateData = [
        'titulo' => 'Tag Atualizada'
    ];

    $updateResponse = $this->putJson("/api/tags/{$tagId}", $updateData, $this->withAuthHeader($auth['token']));
    $updateResponse->assertStatus(200)
        ->assertJson([
            'titulo' => 'Tag Atualizada'
        ]);

    // Deletar
    $deleteResponse = $this->deleteJson("/api/tags/{$tagId}", $this->withAuthHeader($auth['token']));
    $deleteResponse->assertStatus(204);

    $this->assertDatabaseMissing('tags', ['id' => $tagId]);
});

test('regras de validacao de tag', function () {
    $auth = $this->createAuthenticatedUser();

    $response = $this->postJson('/api/tags', [], $this->withAuthHeader($auth['token']));
    $response->assertStatus(422)
        ->assertJsonValidationErrors(['titulo']);

    Tag::factory()->create(['titulo' => 'Tag Existente']);
    
    $response = $this->postJson('/api/tags', [
        'titulo' => 'Tag Existente'
    ], $this->withAuthHeader($auth['token']));
    
    $response->assertStatus(422)
        ->assertJsonValidationErrors(['titulo']);
});

test('tag nao encontrado', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->getJson('/api/tags/9999', $this->withAuthHeader($auth['token']));
    $response->assertStatus(404);
});
<?php

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\AuthenticatesUsers;

uses(RefreshDatabase::class, AuthenticatesUsers::class);

test('listar todas as tags', function () {
    $auth = $this->createAuthenticatedUser();
    Tag::factory()->count(3)->create();

    $response = $this->getJson('/api/tags', $this->withAuthHeader($auth['token']));

    $response->assertStatus(200)
        ->assertJsonCount(3)
        ->assertJsonStructure([
            '*' => [
                'id',
                'titulo',
                'created_at',
                'updated_at'
            ]
        ]);
});

test('criar uma tag', function () {
    $auth = $this->createAuthenticatedUser();
    $tagData = [
        'titulo' => 'Tag de Teste'
    ];

    $response = $this->postJson('/api/tags', $tagData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(201)
        ->assertJsonStructure([
            'id',
            'titulo',
            'created_at',
            'updated_at'
        ])
        ->assertJson([
            'titulo' => 'Tag de Teste'
        ]);

    $this->assertDatabaseHas('tags', [
        'titulo' => 'Tag de Teste'
    ]);
});

test('validar campos obrigatorios ao criar tag', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->postJson('/api/tags', [], $this->withAuthHeader($auth['token']));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['titulo']);
});

test('validar tag existente ao criar tag', function () {
    $auth = $this->createAuthenticatedUser();
    Tag::factory()->create(['titulo' => 'Tag Existente']);

    $tagData = [
        'titulo' => 'Tag Existente'
    ];

    $response = $this->postJson('/api/tags', $tagData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['titulo']);
});

test('obter uma tag especifica', function () {
    $auth = $this->createAuthenticatedUser();
    $tag = Tag::factory()->create();

    $response = $this->getJson("/api/tags/{$tag->id}", $this->withAuthHeader($auth['token']));

    $response->assertStatus(200)
        ->assertJson([
            'id' => $tag->id,
            'titulo' => $tag->titulo
        ]);
});

test('retornar 404 ao consultar uma tag inexistente', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->getJson('/api/tags/999', $this->withAuthHeader($auth['token']));

    $response->assertStatus(404);
});

test('atualizar tag', function () {
    $auth = $this->createAuthenticatedUser();
    $tag = Tag::factory()->create();

    $updateData = [
        'titulo' => 'Título Atualizado'
    ];

    $response = $this->putJson("/api/tags/{$tag->id}", $updateData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(200)
        ->assertJson([
            'titulo' => 'Título Atualizado'
        ]);

    $this->assertDatabaseHas('tags', [
        'id' => $tag->id,
        'titulo' => 'Título Atualizado'
    ]);
});

test('validar tag existente ao atualizar tag', function () {
    $auth = $this->createAuthenticatedUser();
    Tag::factory()->create(['titulo' => 'Tag 1']);
    $tag2 = Tag::factory()->create(['titulo' => 'Tag 2']);

    $updateData = [
        'titulo' => 'Tag 1'
    ];

    $response = $this->putJson("/api/tags/{$tag2->id}", $updateData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['titulo']);
});

test('deletar tag', function () {
    $auth = $this->createAuthenticatedUser();
    $tag = Tag::factory()->create();

    $response = $this->deleteJson("/api/tags/{$tag->id}", [], $this->withAuthHeader($auth['token']));

    $response->assertStatus(204);

    $this->assertDatabaseMissing('tags', [
        'id' => $tag->id
    ]);
});
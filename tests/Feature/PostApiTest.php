<?php

use App\Models\Post;
use App\Models\Usuario;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\AuthenticatesUsers;

uses(RefreshDatabase::class, AuthenticatesUsers::class);

test('listar todos os posts', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();
    Post::factory()->count(3)->create(['id_usuario' => $usuario->id]);

    $response = $this->getJson('/api/posts', $this->withAuthHeader($auth['token']));

    $response->assertStatus(200)
        ->assertJsonCount(3)
        ->assertJsonStructure([
            '*' => [
                'id',
                'id_usuario',
                'data',
                'conteudo',
                'created_at',
                'updated_at',
                'usuario',
                'tags'
            ]
        ]);
});

test('criar um post', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();
    $tags = Tag::factory()->count(2)->create();

    $postData = [
        'id_usuario' => $usuario->id,
        'data' => '2024-01-15',
        'conteudo' => 'Conteúdo do post de teste',
        'tags' => $tags->pluck('id')->toArray()
    ];

    $response = $this->postJson('/api/posts', $postData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(201)
        ->assertJsonStructure([
            'id',
            'id_usuario',
            'data',
            'conteudo',
            'created_at',
            'updated_at',
            'tags'
        ])
        ->assertJson([
            'conteudo' => 'Conteúdo do post de teste',
            'id_usuario' => $usuario->id
        ]);

    $this->assertDatabaseHas('posts', [
        'conteudo' => 'Conteúdo do post de teste'
    ]);

    $this->assertDatabaseHas('post_tag', [
        'id_post' => $response->json('id'),
        'id_tag' => $tags->first()->id
    ]);
});

test('validar campos obrigatorios ao criar post', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->postJson('/api/posts', [], $this->withAuthHeader($auth['token']));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['id_usuario', 'data', 'conteudo']);
});

test('validar usuario existente ao criar post', function () {
    $auth = $this->createAuthenticatedUser();
    $postData = [
        'id_usuario' => 999,
        'data' => '2024-01-15',
        'conteudo' => 'Conteúdo do post'
    ];

    $response = $this->postJson('/api/posts', $postData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['id_usuario']);
});

test('obter um post especifico', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();
    $post = Post::factory()->create(['id_usuario' => $usuario->id]);
    $tags = Tag::factory()->count(2)->create();
    $post->tags()->attach($tags);

    $response = $this->getJson("/api/posts/{$post->id}", $this->withAuthHeader($auth['token']));

    $response->assertStatus(200)
        ->assertJson([
            'id' => $post->id,
            'conteudo' => $post->conteudo,
            'id_usuario' => $usuario->id
        ])
        ->assertJsonStructure([
            'usuario',
            'tags'
        ]);
});

test('retornar 404 ao consultar um post inexistente', function () {
    $auth = $this->createAuthenticatedUser();
    $response = $this->getJson('/api/posts/999', $this->withAuthHeader($auth['token']));

    $response->assertStatus(404);
});

test('atualizar post', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();
    $post = Post::factory()->create(['id_usuario' => $usuario->id]);
    $tags = Tag::factory()->count(3)->create();

    $updateData = [
        'conteudo' => 'Conteúdo atualizado',
        'data' => '2024-01-20',
        'tags' => $tags->pluck('id')->toArray()
    ];

    $response = $this->putJson("/api/posts/{$post->id}", $updateData, $this->withAuthHeader($auth['token']));

    $response->assertStatus(200)
        ->assertJson([
            'conteudo' => 'Conteúdo atualizado'
        ]);

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'conteudo' => 'Conteúdo atualizado'
    ]);

    $this->assertCount(3, $post->fresh()->tags);
});

test('deletar post', function () {
    $auth = $this->createAuthenticatedUser();
    $usuario = Usuario::factory()->create();
    $post = Post::factory()->create(['id_usuario' => $usuario->id]);

    $response = $this->deleteJson("/api/posts/{$post->id}", [], $this->withAuthHeader($auth['token']));

    $response->assertStatus(204);

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id
    ]);
});
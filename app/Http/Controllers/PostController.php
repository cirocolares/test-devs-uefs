<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = Post::with(['usuario', 'tags'])->get();
        return response()->json($posts);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id',
            'data' => 'required|date',
            'conteudo' => 'required|string',
            'tags' => 'sometimes|array',
            'tags.*' => 'exists:tags,id'
        ]);

        $post = Post::create($request->only(['id_usuario', 'data', 'conteudo']));

        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }

        return response()->json($post->load('tags'), 201);
    }

    public function show($id): JsonResponse
    {
        $post = Post::with(['usuario', 'tags'])->findOrFail($id);
        return response()->json($post);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'id_usuario' => 'sometimes|required|exists:usuarios,id',
            'data' => 'sometimes|required|date',
            'conteudo' => 'sometimes|required|string',
            'tags' => 'sometimes|array',
            'tags.*' => 'exists:tags,id'
        ]);

        $post->update($request->only(['id_usuario', 'data', 'conteudo']));

        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }

        return response()->json($post->load('tags'));
    }

    public function destroy($id): JsonResponse
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json(null, 204);
    }
}
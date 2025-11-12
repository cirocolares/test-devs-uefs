<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TagController extends Controller
{
    public function index(): JsonResponse
    {
        $tags = Tag::all();
        return response()->json($tags);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'titulo' => 'required|string|max:255|unique:tags,titulo'
        ]);

        $tag = Tag::create($request->all());

        return response()->json($tag, 201);
    }

    public function show($id): JsonResponse
    {
        $tag = Tag::findOrFail($id);
        return response()->json($tag);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $tag = Tag::findOrFail($id);

        $request->validate([
            'titulo' => 'sometimes|required|string|max:255|unique:tags,titulo,' . $tag->id
        ]);

        $tag->update($request->all());

        return response()->json($tag);
    }

    public function destroy($id): JsonResponse
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();

        return response()->json(null, 204);
    }
}
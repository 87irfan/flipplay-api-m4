<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return MediaResource::collection($query->get());
    }

    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke katalog FlipPlay.',
            'data'    => new MediaResource($media),
        ], 201);
    }

    public function show(Media $media)
    {
        return new MediaResource($media);
    }

    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'title'    => 'sometimes|required|string|max:255',
            'genre'    => 'sometimes|required|string|max:255',
            'score'    => 'sometimes|required|numeric|min:0|max:10',
            'episodes' => 'nullable|integer|min:1',
            'chapters' => 'nullable|integer|min:1',
        ]);

        $media->update($validated);

        return response()->json([
            'message' => 'Data media berhasil diperbarui.',
            'data'    => new MediaResource($media),
        ]);
    }

    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus dari katalog.',
        ]);
    }
}
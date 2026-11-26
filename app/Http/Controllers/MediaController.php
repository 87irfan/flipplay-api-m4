<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    // GET /api/media?type=lagu atau ?search=judul
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return MediaResource::collection($query->latest()->get());
    }

    // POST /api/media
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke katalog FlipPlay.',
            'data'    => new MediaResource($media),
        ], 201);
    }

    // GET /api/media/{id}
    public function show(Media $media)
    {
        return new MediaResource($media);
    }

    // PUT/PATCH /api/media/{id}
    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'title'    => 'sometimes|required|string|max:255',
            'duration' => 'sometimes|required|integer|min:1',
            'artist'   => 'nullable|string|max:255',
            'director' => 'nullable|string|max:255',
        ]);

        $media->update($validated);

        return response()->json([
            'message' => 'Data media berhasil diperbarui.',
            'data'    => new MediaResource($media),
        ]);
    }

    // DELETE /api/media/{id}
    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus dari katalog.',
        ]);
    }

    // POST /api/media/{id}/play (Simulasi memutar media & menambah play_count)
    public function play(Media $media)
    {
        $media->increment('play_count');

        return response()->json([
            'message' => 'Media sedang diputar.',
            'data'    => new MediaResource($media->fresh()),
        ]);
    }
}
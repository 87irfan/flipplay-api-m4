<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        $users = User::with('favorites')->get();
        return UserResource::collection($users);
    }

    // GET /api/users/{user}/favorites
    public function favorites(User $user)
    {
        $user->load('favorites');
        return new UserResource($user);
    }

    // POST /api/users/{user}/favorites
    public function addFavorite(Request $request, User $user)
    {
        $request->validate([
            'media_id' => 'required|exists:media,id',
        ]);

        $mediaId = $request->media_id;

        if ($user->favorites()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media ini sudah ada di daftar favorit user.',
            ], 409);
        }

        $user->favorites()->attach($mediaId);
        $media = Media::find($mediaId);

        return response()->json([
            'message' => "Berhasil menambahkan '{$media->title}' ke favorit {$user->name}.",
            'user'    => new UserResource($user->load('favorites')),
        ], 201);
    }

    // DELETE /api/users/{user}/favorites/{media}
    public function removeFavorite(User $user, Media $media)
    {
        if (!$user->favorites()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tersebut tidak ditemukan di daftar favorit user.',
            ], 404);
        }

        $user->favorites()->detach($media->id);

        return response()->json([
            'message' => "Berhasil menghapus '{$media->title}' dari favorit {$user->name}.",
        ]);
    }
}
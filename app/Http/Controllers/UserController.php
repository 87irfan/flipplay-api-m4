<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('watchlist')->get();
        return UserResource::collection($users);
    }

    public function watchlist(User $user)
    {
        $user->load('watchlist');
        return new UserResource($user);
    }

    public function addWatchlist(Request $request, User $user)
    {
        $request->validate([
            'media_id' => 'required|exists:media,id',
        ]);

        $mediaId = $request->media_id;

        if ($user->watchlist()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media ini sudah ada di dalam watchlist user.',
            ], 409);
        }

        $user->watchlist()->attach($mediaId);
        $media = Media::find($mediaId);

        return response()->json([
            'message' => "Berhasil menambahkan '{$media->title}' ke watchlist {$user->name}.",
            'user'    => new UserResource($user->load('watchlist')),
        ], 201);
    }

    public function removeWatchlist(User $user, Media $media)
    {
        if (!$user->watchlist()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tersebut tidak ditemukan di dalam watchlist user.',
            ], 404);
        }

        $user->watchlist()->detach($media->id);

        return response()->json([
            'message' => "Berhasil menghapus '{$media->title}' dari watchlist {$user->name}.",
        ]);
    }
}
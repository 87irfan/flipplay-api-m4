<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name'     => 'Irfan',
            'email'    => 'irfan@flipplay.test',
            'password' => Hash::make('password123'),
        ]);

        $anime1 = Media::create([
            'title'    => 'One Piece',
            'genre'    => 'Action, Adventure',
            'score'    => 8.72,
            'type'     => 'anime',
            'episodes' => 1120,
        ]);

        $anime2 = Media::create([
            'title'    => 'Sousou no Frieren',
            'genre'    => 'Fantasy, Adventure',
            'score'    => 9.32,
            'type'     => 'anime',
            'episodes' => 28,
        ]);

        $manga1 = Media::create([
            'title'    => 'Solo Leveling',
            'genre'    => 'Action, Fantasy',
            'score'    => 8.68,
            'type'     => 'manga',
            'chapters' => 200,
        ]);

        $user->watchlist()->attach([$anime1->id, $manga1->id]);
    }
}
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
        $user1 = User::create([
            'name'     => 'Irfan',
            'email'    => 'irfan@flipplay.test',
            'password' => Hash::make('password123'),
        ]);

        $user2 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@flipplay.test',
            'password' => Hash::make('password123'),
        ]);

        $lagu1 = Media::create([
            'title'    => 'Hati-Hati di Jalan',
            'duration' => 242,
            'type'     => 'lagu',
            'artist'   => 'Tulus',
        ]);

        $lagu2 = Media::create([
            'title'    => 'Sial',
            'duration' => 243,
            'type'     => 'lagu',
            'artist'   => 'Mahalini',
        ]);

        $film1 = Media::create([
            'title'    => 'Inception',
            'duration' => 8880,
            'type'     => 'film',
            'director' => 'Christopher Nolan',
        ]);

        $film2 = Media::create([
            'title'    => 'Interstellar',
            'duration' => 10140,
            'type'     => 'film',
            'director' => 'Christopher Nolan',
        ]);

        // Set favorit awal untuk User 1 (Irfan)
        $user1->favorites()->attach([$lagu1->id, $film1->id]);
    }
}
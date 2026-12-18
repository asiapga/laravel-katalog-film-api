<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $films = [
            ['title' => 'Laskar Pelangi', 'genre' => 'Drama', 'duration' => 125],
            ['title' => 'Pengabdi Setan', 'genre' => 'Horror', 'duration' => 107],
            ['title' => 'Interstellar', 'genre' => 'Sci-Fi', 'duration' => 169],
            ['title' => 'Spirited Away', 'genre' => 'Animation', 'duration' => 125],
            ['title' => 'Parasite', 'genre' => 'Drama', 'duration' => 132],
            ['title' => 'Spider-Man: Into the Spider-Verse', 'genre' => 'Animation', 'duration' => 117],
        ];

        foreach ($films as $film) {
            Film::firstOrCreate(
                ['title' => $film['title']],
                $film
            );
        }
    }
}

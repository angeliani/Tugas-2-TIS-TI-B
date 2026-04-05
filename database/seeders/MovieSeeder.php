<?php

// Angeliani Junitaviana Herman
// 245150700111021

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $movies = [
            [
                'title' => 'Barbie',
                'director' => 'Greta Gerwig',
                'year' => 2023,
                'description' => 'Barbie mengalami krisis identitas yang membuatnya mempertanyakan dunia dan keberadaannya.'
            ],
            [
                'title' => 'The Super Mario Bros. Movie',
                'director' => 'Aaron Horvath & Michael Jelenic',
                'year' => 2023,
                'description' => 'Petualangan Mario dan Luigi di dunia jamur untuk menyelamatkan Putri Peach.'
            ],
            [
                'title' => 'Oppenheimer',
                'director' => 'Christopher Nolan',
                'year' => 2023,
                'description' => 'Kisah ilmuwan Amerika, J. Robert Oppenheimer, dan perannya dalam pengembangan bom atom.'
            ],
            [
                'title' => 'Guardians of the Galaxy Vol. 3',
                'director' => 'James Gunn',
                'year' => 2023,
                'description' => 'Peter Quill mengumpulkan timnya untuk membela alam semesta dan salah satu anggota mereka sendiri.'
            ],
            [
                'title' => 'Fast X',
                'director' => 'Louis Leterrier',
                'year' => 2023,
                'description' => 'Dom Toretto dan keluarganya menjadi sasaran putra gembong narkoba yang ingin balas dendam.'
            ]
        ];

        // Looping untuk memasukkan semua data di atas ke database
        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title' => 'Bumi Manusia',
            'description' => ' Javanese student struggles against Dutch colonial social structures.',
            'price'=> 112000,
            'stock' => 500,
            'cover_photo' => 'bumi_manusia.jpg',
            'genre_id'  => 4,
            'author_id' => 2,
            ]);

        Book::create([
            'title' => 'Crime and Punishment',
            'description' => 'A deep dive into the mental anguish and moral dilemmas of Rodion Raskolnikov.',
            'price'=> 115000,
            'stock' => 200,
            'cover_photo' => 'crime.jpg',
            'genre_id'  => 5,
            'author_id' => 3,
            ]);

        Book::create([
            'title' => 'The Black Cat',
            'description' => 'A chilling tale of guilt, superstition, and the psychological descent into madness.',
            'price'=> 99000,
            'stock' => 600,
            'cover_photo' => 'blackcat.jpg',
            'genre_id'  => 5,
            'author_id' => 4,
            ]);

        Book::create([
            'title' => 'Bumi Series',
            'description' => 'A teenager with special powers who enters another world and embarks on an exciting adventure.',
            'price'=> 78000,
            'stock' => 400,
            'cover_photo' => 'bumi.jpg',
            'genre_id'  => 3,
            'author_id' => 5,
            ]);


        Book::create([
            'title' => 'Laut Bercerita',
            'description' => 'A haunting tale of student activists during the Indonesian New Orba era.',
            'price'=> 168000,
            'stock' => 1300,
            'cover_photo' => 'lautbercerita.jpg',
            'genre_id'  => 1,
            'author_id' => 1,
            ]);
        
    }
}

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
         $books = [
            [
                'title' => 'Cien años de soledad',
                'author' => 'Gabriel García Márquez',
                'isbn' => '9780307474728',
                'publication_year' => 1967,
                'genre' => 'Realismo mágico',
                'description' => 'Novela clásica latinoamericana.',
                'stock' => 5,
            ],
            [
                'title' => 'Don Quijote moderno',
                'author' => 'Miguel de Cervantes (adaptado)',
                'isbn' => '9788491050245',
                'publication_year' => 1905,
                'genre' => 'Novela',
                'description' => 'Versión moderna de la clásica obra española.',
                'stock' => 3,
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '9780451524935',
                'publication_year' => 1949,
                'genre' => 'Distopía',
                'description' => 'Novela sobre un futuro totalitario.',
                'stock' => 7,
            ],
            [
                'title' => 'El principito',
                'author' => 'Antoine de Saint-Exupéry',
                'isbn' => '9780156012195',
                'publication_year' => 1943,
                'genre' => 'Fábula',
                'description' => 'Historia poética sobre la vida y la amistad.',
                'stock' => 10,
            ],
            [
                'title' => 'La Odisea moderna',
                'author' => 'Homero (adaptado)',
                'isbn' => '9780140268867',
                'publication_year' => 1920,
                'genre' => 'Épica',
                'description' => 'Versión moderna de la clásica Odisea.',
                'stock' => 2,
            ],
            [
                'title' => 'Hamlet contemporáneo',
                'author' => 'William Shakespeare (adaptado)',
                'isbn' => '9780141015866',
                'publication_year' => 1910,
                'genre' => 'Tragedia',
                'description' => 'Adaptación de Hamlet para el siglo XX.',
                'stock' => 4,
            ],
            [
                'title' => 'Orgullo y prejuicio',
                'author' => 'Jane Austen (adaptado)',
                'isbn' => '9780141439518',
                'publication_year' => 1920,
                'genre' => 'Romántica',
                'description' => 'Historia de amor y sociedad inglesa.',
                'stock' => 6,
            ],
            [
                'title' => 'Moby Dick moderno',
                'author' => 'Herman Melville (adaptado)',
                'isbn' => '9780142437247',
                'publication_year' => 1915,
                'genre' => 'Aventura',
                'description' => 'La épica caza de la ballena blanca.',
                'stock' => 0,
            ],
            [
                'title' => 'El gran Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '9780743273565',
                'publication_year' => 1925,
                'genre' => 'Novela',
                'description' => 'Crítica a la sociedad estadounidense de los años 20.',
                'stock' => 8,
            ],
            [
                'title' => 'Crónica de una muerte anunciada',
                'author' => 'Gabriel García Márquez',
                'isbn' => '9780307389732',
                'publication_year' => 1981,
                'genre' => 'Novela',
                'description' => 'Historia de un asesinato inevitable.',
                'stock' => 5,
            ],
            [
                'title' => 'Fahrenheit 451',
                'author' => 'Ray Bradbury',
                'isbn' => '9781451673319',
                'publication_year' => 1953,
                'genre' => 'Distopía',
                'description' => 'Novela sobre censura y control social.',
                'stock' => 9,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}

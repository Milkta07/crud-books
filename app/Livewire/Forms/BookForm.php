<?php

namespace App\Livewire\Forms;

use App\Models\Book;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class BookForm extends Form
{
    public ?Book $book = null;

    //Validation attribute with Livewire
   #[Validate('required|string|max:255', as: 'book title')]
    public $title;
    #[Validate('required|string|max:255')]
    public $author;
    #[Validate('required|string|max:13')]
    public $isbn;
    #[Validate('required|integer|min:0')] 
    public $publication_year;
    public $genre;
    #[Validate('nullable|string|max:1000')]
    public $description;
    #[Validate('required|integer|min:0')]
    public $stock = 0;

    public function setBook(Book $book){
        $this->book = $book;

        $this->title = $book->title;
        $this->author = $book->author;
        $this->isbn = $book->isbn;
        $this->publication_year = $book->publication_year;
        $this->genre = $book->genre;
        $this->description = $book->description;
        $this->stock = $book->stock;
    }

        public function rules(){
        return [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => [
            'required',
            'string',
            'max:13',
            Rule::unique('books', 'isbn')->ignore($this->book?->id),
        ],
            'publication_year' => 'required|integer|min:0',
            'genre' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'stock' => 'required|integer|min:0',
        ];
    }

    public function store(){
        $this->validate($this->rules());

        //Establishing the creation of a book record
        Book::create([
            'title' => $this->title,
            'author' => $this->author,
            'isbn' => $this->isbn,
            'publication_year' => $this->publication_year,
            'genre' => $this->genre,
            'description' => $this->description,
            'stock' => $this->stock,
        ]);
    }

    public function update(){
        $this->validate($this->rules());

        //Establishing the update of a book record
        $this->book->update(
           $this->all(),
        );
    }

}

<?php

namespace App\Livewire\Books;

use App\Models\Book;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function delete(Book $book)
    {
        $book->delete();
        session()->flash('message', 'Libro eliminado exitosamente.');
        $this->redirectRoute('books.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.books.index',[
            'books' => Book::latest()->paginate(10),
        ]);
    }
}

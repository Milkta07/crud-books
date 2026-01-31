<?php

namespace App\Livewire\Books;

use App\Livewire\Forms\BookForm;
use App\Models\Book;
use Livewire\Component;

class Update extends Component
{
    public BookForm $form;

    public function mount(Book $book)
    {
        $this->form->setBook($book);
    }

    public function save()
    {
        $this->form->update();

        //Before redirecting, you might want to set a session flash message
        session()->flash('success', 'Libro actualizado exitosamente.');

        //Redirect from Livewire to books index 
        $this->redirectRoute('books.index', navigate:true);
    }

    public function render()
    {
        return view('livewire.books.create');
    }
}

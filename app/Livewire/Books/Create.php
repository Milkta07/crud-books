<?php

namespace App\Livewire\Books;

use App\Livewire\Forms\BookForm;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
  
    public BookForm $form;    


    public function save()
    {
        $this->form->store();

        //Redirect from Laravel to books index (total page refresh)
        //redirect()->route('books.index');

        //Before redirecting, you might want to set a session flash message
        session()->flash('success', 'Libro registrado exitosamente.');

        //Redirect from Livewire to books index 
        $this->redirectRoute('books.index', navigate:true);
    }

    public function render()
    {
        return view('livewire.books.create');
    }
}

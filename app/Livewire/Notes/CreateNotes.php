<?php

namespace App\Livewire\Notes;

use App\Models\Notes;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateNotes extends Component
{
    public $title;
    public $desc;

    public function save(){
        $this->validate([
            'title' => 'required',
            'desc' => 'required',
        ],[
            'title.required' => 'Title is required',
            'desc.required' => 'Description is required',
        ]);

        Notes::create([
            'title' => $this->title,
            'desc' => $this->desc,
            'user_id' => Auth::user()->id,
        ]);
        session()->flash('message', 'Note created successfully.');
        $this->reset();
        return redirect()->route('notes.index');
        
    }
    public function render()
    {
        return view('livewire.notes.create-notes');
    }
}

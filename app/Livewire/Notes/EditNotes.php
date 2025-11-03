<?php

namespace App\Livewire\Notes;

use App\Models\Notes;
use Livewire\Component;

class EditNotes extends Component
{
    public Notes $note;
    public $title;
    public $desc;

    public function mount(Notes $note)
    {
        $this->note = $note;
        $this->title = $note->title;
        $this->desc = $note->desc;
    }

    public function update()
    {
        $this->validate([
            'title' => 'required',
            'desc' => 'required',
        ]);

        $this->note->update([
            'title' => $this->title,
            'desc' => $this->desc,
        ]);

        session()->flash('message', 'Note updated successfully.');

        return $this->redirect('/notes', navigate: true);
    }

    public function render()
    {
        return view('livewire.notes.edit-notes')
            ->extends('layouts.app')
            ->section('content');
           
          
    }
}
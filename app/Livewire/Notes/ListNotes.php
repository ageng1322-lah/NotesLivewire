<?php

namespace App\Livewire\Notes;

use App\Models\Notes;
use Livewire\Component;

class ListNotes extends Component
{
     public function delete($noteId)
    {
        $note = Notes::findOrFail($noteId);
        $note->delete();
        session()->flash('message', 'Note deleted successfully.');
    }
    public function render()
    {
        $notes = Notes::all();
        return view('livewire.notes.list-notes', [
            'notes' => $notes,
        ]);
    }
}

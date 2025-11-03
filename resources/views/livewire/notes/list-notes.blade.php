<div class="space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-green-400">List of Notes</h2>
        <a href="{{ route('notes.create') }}">
        <button class="px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-black font-semibold rounded-lg hover:opacity-90 transition-all duration-300 shadow-lg shadow-green-500/20">
            Add New Note
        </button>
        </a>
    </div>
    
    <p class="text-gray-300 mb-6">lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum.</p>
    
    @foreach ($notes as $note)
        <div class="bg-gray-800/70 backdrop-blur-sm rounded-xl p-5 mb-4 border-l-4 border-green-500 shadow-lg hover:shadow-green-500/10 transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-white mb-2">{{ $note->title }}</h3>
                    <p class="text-gray-300 mb-3">{{ $note->desc }}</p>
                    <p class="text-gray-500 text-sm">User ID: {{ $note->user_id }}</p>
                </div>
                
                <div class="flex space-x-2 ml-4">
                    <a href="{{ route('notes.edit', $note->id) }}">
                    <button wire:click="edit({{ $note->id }})" class="p-2 bg-green-600/20 text-green-400 rounded-lg hover:bg-green-600/30 transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                    </button>
                    </a>
                   
                    <button wire:click="delete({{ $note->id }})" class="p-2 bg-red-600/20 text-red-400 rounded-lg hover:bg-red-600/30 transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endforeach
    
    @if ($notes->count() === 0)
        <div class="text-center py-12">
            <div class="inline-block p-4 rounded-full bg-gray-800/50 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-500/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-300 mb-2">No notes found</h3>
            <p class="text-gray-500">Create your first note to get started</p>
        </div>
    @endif
</div>
<div class="">
    <form wire:submit.prevent="save">
        <div class="mb-4">
            <input 
                type="text" 
                wire:model="title" 
                placeholder="Title"
                class="w-full px-4 py-3 bg-gray-900 border border-purple-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 text-white"
            >
            @error('title')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="mb-6">
            <textarea 
                wire:model="desc" 
                placeholder="Description"
                rows="4"
                class="w-full px-4 py-3 bg-gray-900 border border-purple-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 text-white"
            ></textarea>
            @error('description')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>
        
        <button 
            type="submit" 
            class="w-full py-3 px-4 bg-gradient-to-r from-purple-600 to-indigo-700 hover:from-purple-700 hover:to-indigo-800 text-white font-semibold rounded-lg shadow-md transition duration-300 ease-in-out transform hover:-translate-y-1 hover:shadow-lg"
        >
            Add Note
        </button>
    </form>
    
    @if(session()->has('message'))
        <div class="mt-4 p-3 bg-green-900 text-green-200 rounded-lg">
            {{ session('message') }}
        </div>
    @endif
</div>
@extends('layouts.app')

@section('title', 'Notes - Livewire')
@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-black text-white p-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl font-bold mb-8 text-center">
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-500">
                    List Notes
                </span>
            </h1>
            
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl border border-green-500/30 p-6">
                @livewire('notes.list-notes')
            </div>
        </div>
    </div>
@endsection





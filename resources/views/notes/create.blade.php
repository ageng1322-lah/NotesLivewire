@extends('layouts.app')

@section('title', 'Create Note')
@section('content')
<style>
    /* Tema Hitam dengan Gradasi Ungu Aurora */
    body {
        background-color: #0a0a0a;
        color: #ffffff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .container {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(138, 43, 226, 0.3);
        padding: 30px;
        max-width: 700px;
    }
    
    h2 {
        color: #ffffff;
        text-align: center;
        margin-bottom: 30px;
        font-weight: 600;
        text-shadow: 0 0 10px rgba(138, 43, 226, 0.7);
    }
    
    .form-container {
        background: rgba(20, 20, 40, 0.7);
        border-radius: 12px;
        padding: 25px;
        border: 1px solid rgba(138, 43, 226, 0.3);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    input[type="text"] {
        width: 100%;
        padding: 15px;
        margin-bottom: 20px;
        background: rgba(30, 30, 50, 0.8);
        border: 2px solid rgba(138, 43, 226, 0.4);
        border-radius: 8px;
        color: #ffffff;
        font-size: 16px;
        transition: all 0.3s ease;
    }
    
    input[type="text"]:focus {
        outline: none;
        border-color: #9d4edd;
        box-shadow: 0 0 10px rgba(157, 78, 221, 0.5);
    }
    
    input[type="text"]::placeholder {
        color: #c0a8f0;
    }
    
    button[type="submit"] {
        width: 100%;
        padding: 15px;
        background: linear-gradient(90deg, #7209b7, #560bad, #480ca8, #3a0ca3, #3f37c9);
        background-size: 300% 300%;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        animation: aurora 3s ease infinite;
    }
    
    button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 15px rgba(138, 43, 226, 0.5);
    }
    
    @keyframes aurora {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    /* Efek aurora pada container */
    .container::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(120deg, rgba(138, 43, 226, 0.1), rgba(75, 0, 130, 0.1), rgba(138, 43, 226, 0.1));
        border-radius: 15px;
        z-index: -1;
    }
</style>

<div class="container mx-auto p-6 position-relative mt-10">
    <h2>Create Note</h2>
    
    <div class="form-container">
        @livewire('notes.create-notes')
    </div>
</div>

@endsection
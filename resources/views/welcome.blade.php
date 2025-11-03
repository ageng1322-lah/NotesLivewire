@extends('layouts.app')

@section('content')
    <style>
        /* Tema Hitam dan Hijau Aurora */
        :root {
            --aurora-green: #00ff88;
            --aurora-green-dark: #00cc6a;
            --aurora-green-light: #33ffaa;
            --bg-dark: #0a0a0a;
            --bg-darker: #000000;
            --text-light: #e0e0e0;
            --text-dim: #a0a0a0;
        }
        
        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
        }
        
        .bg-dots {
            background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0, 255, 136, 0.15)'/%3E%3C/svg%3E");
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, var(--bg-darker) 0%, #111111 100%);
        }
        
        .glass-card {
            background: rgba(10, 10, 10, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            /* Transisi yang lebih halus untuk glass-card */
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .glass-card:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 25px 50px rgba(0, 255, 136, 0.25);
            border-color: rgba(0, 255, 136, 0.6);
        }
        
        .hero-image {
            max-height: 600px;
            object-fit: contain;
            animation: float 8s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        
        .feature-icon {
            /* Transisi yang lebih halus untuk ikon */
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .glass-card:hover .feature-icon {
            transform: scale(1.15) rotate(8deg);
        }
        
        .cta-button {
            position: relative;
            overflow: hidden;
            z-index: 1;
            background: linear-gradient(90deg, var(--aurora-green), var(--aurora-green-dark));
            /* Transisi yang lebih halus untuk tombol CTA */
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .cta-button:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            z-index: -1;
            /* Transisi yang lebih halus untuk efek sebelum */
            transition: all 0.7s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .cta-button:hover:before {
            left: 100%;
        }
        
        .cta-button:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 255, 136, 0.4);
        }
        
        .text-gradient {
            background: linear-gradient(90deg, var(--aurora-green), var(--aurora-green-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .testimonial-card {
            /* Transisi yang lebih halus untuk kartu testimonial */
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .testimonial-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }
        
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.6;
            z-index: -1;
        }
        
        .shape-1 {
            width: 300px;
            height: 300px;
            background: var(--aurora-green);
            top: -100px;
            right: -100px;
            animation: move1 20s infinite alternate;
        }
        
        .shape-2 {
            width: 200px;
            height: 200px;
            background: var(--aurora-green-light);
            bottom: -50px;
            left: -50px;
            animation: move2 18s infinite alternate;
        }
        
        @keyframes move1 {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(40px, 40px) rotate(15deg); }
        }
        
        @keyframes move2 {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-30px, -30px) rotate(-15deg); }
        }
        
        .nav-link {
            position: relative;
            /* Transisi yang lebih halus untuk navigasi */
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .nav-link:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--aurora-green);
            /* Transisi yang lebih halus untuk efek bawah navigasi */
            transition: width 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .nav-link:hover:after {
            width: 100%;
        }
        
        .nav-link:hover {
            color: var(--aurora-green);
        }
        
        .auth-button {
            background: linear-gradient(90deg, var(--aurora-green), var(--aurora-green-dark));
            color: #000;
            font-weight: 700;
            padding: 14px 32px;
            border-radius: 50px;
            display: inline-block;
            margin: 10px;
            /* Transisi yang lebih halus untuk tombol auth */
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 6px 20px rgba(0, 255, 136, 0.3);
        }
        
        .auth-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 255, 136, 0.5);
        }
        
        .auth-button-secondary {
            background: transparent;
            color: var(--aurora-green);
            border: 2px solid var(--aurora-green);
            font-weight: 700;
            padding: 14px 32px;
            border-radius: 50px;
            display: inline-block;
            margin: 10px;
            /* Transisi yang lebih halus untuk tombol auth sekunder */
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .auth-button-secondary:hover {
            background: rgba(0, 255, 136, 0.15);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 255, 136, 0.2);
        }
        
        /* Tambahkan transisi untuk link di footer */
        a {
            transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        /* Efek hover untuk gambar */
        img {
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        img:hover {
            transform: scale(1.02);
        }
    </style>

    <div class="relative min-h-screen bg-center sm:flex sm:justify-center sm:items-center bg-dots selection:bg-green-500 selection:text-white overflow-hidden">
        <!-- Floating Shapes -->
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        
    

        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Hero Section -->
          
            <!-- Tombol Login dan Register di Tengah Halaman -->
            <div class="flex justify-center my-16">
                <div class="glass-card p-8 rounded-3xl max-w-md w-full text-center">
                    <h2 class="text-2xl font-bold text-white mb-6">Access Your Account</h2>
                    <p class="text-gray-300 mb-8">Sign in to your account or create a new one to start organizing your notes</p>
                    
                    @auth
                        <a href="{{ route('notes.index') }}" class="auth-button w-full">
                            Go to Dashboard
                        </a>
                   @else
                        <a href="{{ route('login') }}" class="auth-button w-full">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="auth-button-secondary w-full">
                            Create Account
                        </a>
                    @endif
                    
                    <div class="mt-6 text-sm text-gray-400">
                        By signing up, you agree to our Terms of Service and Privacy Policy
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="mb-20">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                        Everything you need in a notes app
                    </h2>
                    <p class="text-lg text-gray-300">
                        Designed with simplicity and functionality in mind. Experience the perfect balance of form and function.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="glass-card p-8 rounded-3xl">
                        <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 mb-6">
                            <svg class="w-7 h-7 text-black feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Rich Text Editing</h3>
                        <p class="text-gray-300">
                            Format your notes with headers, lists, bold, italics, and more. Create beautiful, organized content.
                        </p>
                    </div>
                    
                    <div class="glass-card p-8 rounded-3xl">
                        <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 mb-6">
                            <svg class="w-7 h-7 text-black feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Sync Across Devices</h3>
                        <p class="text-gray-300">
                            Access your notes from your phone, tablet, or computer. Changes sync instantly across all devices.
                        </p>
                    </div>
                    
                    <div class="glass-card p-8 rounded-3xl">
                        <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 mb-6">
                            <svg class="w-7 h-7 text-black feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Secure & Private</h3>
                        <p class="text-gray-300">
                            Your notes are encrypted and secure. We prioritize your privacy and never share your data.
                        </p>
                    </div>
                    
                    <div class="glass-card p-8 rounded-3xl">
                        <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 mb-6">
                            <svg class="w-7 h-7 text-black feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Organize & Tag</h3>
                        <p class="text-gray-300">
                            Create notebooks, tag your notes, and use powerful search to find exactly what you need.
                        </p>
                    </div>
                    
                    <div class="glass-card p-8 rounded-3xl">
                        <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 mb-6">
                            <svg class="w-7 h-7 text-black feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Media Support</h3>
                        <p class="text-gray-300">
                            Add images, attachments, and more to your notes. Capture and store all types of content.
                        </p>
                    </div>
                    
                    <div class="glass-card p-8 rounded-3xl">
                        <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 mb-6">
                            <svg class="w-7 h-7 text-black feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Collaborate</h3>
                        <p class="text-gray-300">
                            Share notes with others and collaborate in real-time. Perfect for teams and projects.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Testimonials Section -->
       

            <!-- CTA Section -->
         

            <!-- Footer -->
            <div class="pt-12 border-t border-gray-800">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-6 md:mb-0">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                            </svg>
                            <span class="text-xl font-bold text-white">Notes</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-400">
                            &copy; {{ date('Y') }} Notes App. All rights reserved.
                        </p>
                    </div>
                    <div class="flex flex-wrap justify-center gap-6">
                        <a href="#" class="text-gray-400 hover:text-white">Terms</a>
                        <a href="#" class="text-gray-400 hover:text-white">Privacy</a>
                        <a href="#" class="text-gray-400 hover:text-white">Security</a>
                        <a href="#" class="text-gray-400 hover:text-white">Status</a>
                        <a href="#" class="text-gray-400 hover:text-white">Help Center</a>
                    </div>
                </div>
                <div class="mt-8 text-center text-sm text-gray-400">
                    Made with ❤️ by the Notes Team
                </div>
            </div>
        </div>
    </div>
@endsection
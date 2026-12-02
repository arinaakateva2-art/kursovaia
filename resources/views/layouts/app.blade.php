<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Тёплые вести</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-cream text-chocolate">
        
        <header class="text-white shadow-sm relative" style="background-color: #B08A7F;" x-data="{ open: false }">
            <div class="max-w-[1400px] mx-auto px-6 sm:px-8">
                <div class="flex justify-between items-center h-20">
                    
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('posts.index') }}">
                            <img src="{{ asset('images/logo.png') }}" alt="Тёплые вести" class="h-12 w-auto object-contain">
                        </a>
                    </div>

                    <nav class="hidden md:flex space-x-8 text-sm font-medium">
                        <a href="{{ route('dashboard') }}" class="transition hover:opacity-70" style="color: #1a1a1a;">Панель управления</a>
                        
                        @auth
                            @if(in_array(auth()->user()->role, ['author', 'manager', 'admin']))
                                <a href="{{ route('posts.my') }}" class="transition hover:opacity-70" style="color: #1a1a1a;">Мои новости</a>
                            @endif
                            
                            @if(in_array(auth()->user()->role, ['manager', 'admin']))
                                <a href="{{ route('moderation.index') }}" class="transition hover:opacity-70" style="color: #1a1a1a;">Модерация</a>
                            @endif
                            
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="transition hover:opacity-70" style="color: #1a1a1a;">Админ панель</a>
                            @endif
                        @endauth
                    </nav>

                    <div class="hidden md:flex items-center relative" x-data="{ userMenuOpen: false }">
                        @auth
                            <button @click="userMenuOpen = !userMenuOpen" class="inline-flex items-center text-sm font-bold focus:outline-none" style="color: #1a1a1a;">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>

                            <div x-show="userMenuOpen" @click.away="userMenuOpen = false" x-transition
                                class="absolute right-0 mt-2 w-80 rounded-xl shadow-xl z-50 overflow-hidden"
                                style="background-color: #C7C2AF; top: 100%; border: 1px solid rgba(0,0,0,0.05);">
                                
                                <div class="py-2 flex flex-col text-sm whitespace-nowrap" style="color: #654D43;">
                                    <a href="{{ route('dashboard') }}" class="px-6 py-3 hover:bg-white/30 transition">Панель управления</a>

                                    @if(in_array(auth()->user()->role, ['author', 'manager', 'admin']))
                                        <a href="{{ route('posts.my') }}" class="px-6 py-3 hover:bg-white/30 transition">Мои новости</a>
                                    @endif

                                    @if(in_array(auth()->user()->role, ['manager', 'admin']))
                                        <a href="{{ route('moderation.index') }}" class="px-6 py-3 hover:bg-white/30 transition">Модерация</a>
                                    @endif

                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 hover:bg-white/30 transition">Админ панель</a>
                                    @endif

                                    <a href="{{ route('profile.edit') }}" class="px-6 py-3 hover:bg-white/30 transition">Профиль</a>
                                    
                                    <hr class="border-[#654D43]/20 my-1">
                                    
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-6 py-3 hover:bg-white/30 transition text-red-800 font-bold">Выйти</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center space-x-6 text-sm font-medium">
                                <a href="{{ route('login') }}" class="transition hover:opacity-70" style="color: #1a1a1a;">Вход</a>
                                <a href="{{ route('register') }}" class="transition hover:opacity-70" style="color: #1a1a1a;">Регистрация</a>
                            </div>
                        @endauth
                    </div>

                    <div class="md:hidden relative" x-data="{ mobileMenuOpen: false }">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="hover:opacity-70 focus:outline-none p-2" style="color: #F9F3E5;">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                            <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-transition
                                class="absolute right-0 mt-2 w-80 rounded-xl shadow-xl z-50 overflow-hidden"
                                style="background-color: #C7C2AF; top: 100%; border: 1px solid rgba(0,0,0,0.05);">
                            <div class="py-2 flex flex-col text-sm text-[#654D43] whitespace-nowrap">
                                <a href="{{ route('dashboard') }}" class="px-6 py-3 hover:bg-white/30 transition">Панель управления</a>
                                @auth
                                    @if(in_array(auth()->user()->role, ['author', 'manager', 'admin']))
                                        <a href="{{ route('posts.my') }}" class="px-6 py-3 hover:bg-white/30 transition">Мои новости</a>
                                    @endif
                                    @if(in_array(auth()->user()->role, ['manager', 'admin']))
                                        <a href="{{ route('moderation.index') }}" class="px-6 py-3 hover:bg-white/30 transition">Модерация</a>
                                    @endif
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 hover:bg-white/30 transition">Админ панель</a>
                                    @endif
                                    <a href="{{ route('profile.edit') }}" class="px-6 py-3 hover:bg-white/30 transition">Профиль</a>
                                    <hr class="border-[#654D43]/20 my-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-6 py-3 hover:bg-white/30 transition text-red-800 font-bold">Выйти</button>
                                    </form>
                                @else
                                    <hr class="border-[#654D43]/20 my-1">
                                    <a href="{{ route('login') }}" class="px-6 py-3 hover:bg-white/30 transition">Вход</a>
                                    <a href="{{ route('register') }}" class="px-6 py-3 hover:bg-white/30 transition">Регистрация</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="pb-6 px-4 relative z-10">
                <div class="max-w-4xl mx-auto relative" style="position: relative;">
                    <form action="{{ route('posts.index') }}" method="GET" style="position: relative; display: flex; align-items: center;">
                        <div style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); pointer-events: none; z-index: 10;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#654D43" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Поиск..." 
                               style="width: 100%; background-color: #F9F3E5 !important; border: none !important; outline: none !important; border-radius: 9999px; padding: 14px 20px 14px 56px; color: #654D43; font-size: 16px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);">
                    </form>
                </div>
            </div>
        </header>

        <main class="min-h-screen">
            {{ $slot }}
        </main>

    </body>
</html>
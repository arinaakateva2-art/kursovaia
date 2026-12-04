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
        
        <div x-data="{ 
                openMenu: false, 
                showModal: false,
                init() {
                    window.addEventListener('open-contact-modal', () => {
                        this.openMenu = false;
                        this.showModal = true;
                    });
                }
             }">
            
            <header class="text-white shadow-sm relative z-50" style="background-color: #B08A7F;">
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

                        <div class="hidden md:flex items-center relative">
                            @auth
                                <button @click="openMenu = !openMenu" class="inline-flex items-center text-sm font-bold focus:outline-none" style="color: #1a1a1a;">
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4 transition-transform duration-200" :class="{'rotate-180': openMenu}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>

                                <div x-show="openMenu" 
                                     @click.away="openMenu = false" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="absolute right-0 mt-2 w-80 rounded-xl shadow-xl z-50 overflow-hidden"
                                     style="background-color: #C7C2AF; top: 100%; border: 1px solid rgba(0,0,0,0.05); display: none;">
                                    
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
                                        
                                        <a href="#" @click.prevent="window.dispatchEvent(new CustomEvent('open-contact-modal'))" class="px-6 py-3 hover:bg-white/30 transition">Сотрудничество</a>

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

                        <div class="md:hidden relative">
                            <button @click="openMenu = !openMenu" class="hover:opacity-70 focus:outline-none p-2" style="color: #F9F3E5;">
                                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path x-show="!openMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path x-show="openMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <div x-show="openMenu" 
                                 @click.away="openMenu = false" 
                                 x-transition
                                 class="absolute right-0 mt-2 w-80 rounded-xl shadow-xl z-50 overflow-hidden"
                                 style="background-color: #C7C2AF; top: 100%; border: 1px solid rgba(0,0,0,0.05); display: none;">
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
                                        
                                        <a href="#" @click.prevent="window.dispatchEvent(new CustomEvent('open-contact-modal'))" class="px-6 py-3 hover:bg-white/30 transition">Сотрудничество</a>
                                        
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
                    <div class="max-w-4xl mx-auto relative">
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

            <main class="min-h-screen relative">
                {{ $slot }}
            </main>

            <div x-show="showModal" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-[9999] overflow-y-auto flex items-center justify-center"
                 style="display: none; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px);">
                
                <div style="background-color: #F9F3E5; padding: 40px; border-radius: 30px; width: 90%; max-width: 450px; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.2);"
                     @click.away="showModal = false">
                    
                    <button @click="showModal = false" 
                            style="position: absolute; top: 15px; right: 20px; font-size: 28px; color: #654D43; background: none; border: none; cursor: pointer;">
                        &times;
                    </button>

                    <h3 style="font-family: 'Playfair Display', serif; font-size: 24px; color: #654D43; text-align: center; margin-bottom: 20px;">
                        Сотрудничество
                    </h3>
                    
                    <p style="text-align: center; font-size: 14px; color: #654D43; margin-bottom: 20px;">
                        Заполните форму, и мы свяжемся с вами.
                    </p>

                    @if(session('success'))
                        <div style="background-color: #dcfce7; color: #15803d; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; text-align: center;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('applications.store') }}" method="POST">
                        @csrf
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-size: 14px; color: #654D43; font-weight: bold; margin-bottom: 5px;">Ваше имя</label>
                            <input type="text" name="name" 
                                   value="{{ auth()->user()->name ?? old('name') }}" 
                                   required 
                                   placeholder="Иван Иванов"
                                   style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #C7C2AF; background-color: white; color: #654D43; outline: none;">
                            @error('name') <span style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span> @enderror
                        </div>

                        @auth
                            <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                        @endauth
                        
                        @guest
                            <div style="margin-bottom: 15px;">
                                <label style="display: block; font-size: 14px; color: #654D43; font-weight: bold; margin-bottom: 5px;">Ваш Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" required 
                                       placeholder="example@mail.com"
                                       style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #C7C2AF; background-color: white; color: #654D43; outline: none;">
                                @error('email') <span style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span> @enderror
                            </div>
                        @endguest
                        
                        <div style="margin-bottom: 25px;">
                            <label style="display: block; font-size: 14px; color: #654D43; font-weight: bold; margin-bottom: 5px;">Сообщение</label>
                            <textarea name="message" rows="4" required 
                                      style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #C7C2AF; background-color: white; color: #654D43; outline: none; resize: none;"
                                      placeholder="Хочу стать автором...">{{ old('message') }}</textarea>
                            @error('message') <span style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" 
                                style="width: 100%; padding: 14px; border-radius: 12px; background-color: #654D43; color: white; font-weight: bold; border: none; cursor: pointer; font-size: 16px; transition: 0.3s;"
                                onmouseover="this.style.opacity='0.9'" 
                                onmouseout="this.style.opacity='1'">
                            Отправить заявку
                        </button>
                    </form>
                </div>
            </div>

        </div> 
    </body>
</html>
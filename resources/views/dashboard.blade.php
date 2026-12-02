<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Панель управления') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 flex justify-between items-center">
                    <div>
                        <h3 class="text-2xl font-bold text-[#5c4441]">Привет, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Вы вошли как <span class="font-bold text-[#7a5c58]">{{ Auth::user()->role }}</span>.
                        </p>
                    </div>
                    <a href="{{ route('posts.index') }}" style="background-color: #f1e4e2; color: #5c4441; padding: 8px 16px; border-radius: 20px; font-weight: bold; text-decoration: none;">
                        На главную
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                
                <div class="stat-card bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div style="background-color: #e3cece; color: #5c4441;" class="stat-icon p-4 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium mb-1">Всего новостей</p>
                        <p class="text-2xl font-bold text-[#5c4441] leading-none">{{ \App\Models\Post::count() }}</p>
                    </div>
                </div>

                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'manager')
                <div class="stat-card bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div style="background-color: #fef3c7; color: #d97706;" class="stat-icon p-4 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium mb-1">На модерации</p>
                        <p class="text-2xl font-bold text-[#5c4441] leading-none">{{ \App\Models\Post::where('status', 'pending')->count() }}</p>
                    </div>
                </div>
                @endif

                <div class="stat-card bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div style="background-color: #f1e4e2; color: #5c4441;" class="stat-icon p-4 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium mb-1">Ваш доступ</p>
                        <p class="text-2xl font-bold text-[#5c4441] capitalize leading-none">{{ Auth::user()->role }}</p>
                    </div>
                </div>

            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h4 class="text-lg font-bold text-[#5c4441] mb-4">Быстрые действия</h4>
                
                <div class="flex flex-wrap gap-4">
                    
                    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'manager')
                        <a href="{{ route('moderation.index') }}" style="background-color: #7a5c58; color: white; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; transition: 0.3s;" onmouseover="this.style.backgroundColor='#5c4441'" onmouseout="this.style.backgroundColor='#7a5c58'">
                            Очередь модерации
                        </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'manager' || Auth::user()->role === 'author')
                        <a href="{{ route('posts.create') }}" style="background-color: #e3cece; color: #5c4441; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; transition: 0.3s;" onmouseover="this.style.backgroundColor='#d4bcbc'" onmouseout="this.style.backgroundColor='#e3cece'">
                            + Добавить новость
                        </a>
                    @endif
                    
                    <a href="{{ route('profile.edit') }}" style="background-color: #f7ebe8; color: #5c4441; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; border: 1px solid #e3cece;">
                        Настроить профиль
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" style="background-color: #ffffff; color: #7a5c58; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; border: 2px solid #7a5c58;">
                            Админ-панель
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
    
    <style>
        .stat-card {
            display: flex;
            align-items: center;
            padding: 1.5rem; 
        }
        
        .stat-icon {
            margin-right: 1.5rem;
            flex-shrink: 0;
        }
    </style>
</x-app-layout>
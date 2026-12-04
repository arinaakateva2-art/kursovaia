<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Панель управления') }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12 bg-cream min-h-screen" style="background-color: #F9F3E5;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-5 sm:p-6 text-gray-900 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-[#654D43]">Привет, {{ Auth::user()->name }}!</h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">
                            Вы вошли как <span class="font-bold text-[#B08A7F] capitalize">{{ Auth::user()->role }}</span>.
                        </p>
                    </div>
                    <a href="{{ route('posts.index') }}" class="w-full sm:w-auto text-center px-4 py-2 rounded-full font-bold transition hover:opacity-90"
                       style="background-color: #f1e4e2; color: #654D43;">
                        На главную
                    </a>
                </div>
            </div>

            @if(isset($myApplication))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 border-l-4 
                    @if($myApplication->status === 'pending') border-yellow-400 
                    @elseif($myApplication->status === 'approved') border-green-500 
                    @else border-red-500 @endif">
                    
                    <div class="p-5 sm:p-6">
                        <h4 class="text-base sm:text-lg font-bold text-[#654D43] mb-3">Статус вашей заявки на сотрудничество</h4>
                        
                        @if($myApplication->status === 'pending')
                            <div class="bg-yellow-50 text-yellow-700 p-3 rounded-lg flex items-center gap-2 text-sm sm:text-base">
                                <span class="text-xl">⏳</span> Ваша заявка находится на рассмотрении.
                            </div>
                        @elseif($myApplication->status === 'approved')
                            <div class="bg-green-50 text-green-700 p-3 rounded-lg flex items-center gap-2 text-sm sm:text-base">
                                <span class="text-xl">✅</span> Поздравляем! Ваша заявка одобрена. Теперь вы можете публиковать новости.
                            </div>
                        @else
                            <div class="bg-red-50 text-red-700 p-3 rounded-lg flex items-center gap-2 text-sm sm:text-base">
                                <span class="text-xl">❌</span> К сожалению, ваша заявка была отклонена.
                            </div>
                            
                            @if($myApplication->admin_comment)
                                <div class="mt-4 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                    <span class="block text-xs sm:text-sm font-bold text-gray-600 mb-1">Комментарий администратора:</span>
                                    <p class="text-gray-800 italic text-sm sm:text-base">"{{ $myApplication->admin_comment }}"</p>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 mb-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-6 flex items-center gap-4">
                    <div class="p-3 sm:p-4 rounded-full flex items-center justify-center shrink-0" style="background-color: #e3cece; color: #654D43;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-500 font-medium mb-1">Всего новостей</p>
                        <p class="text-xl sm:text-2xl font-bold text-[#654D43] leading-none">{{ \App\Models\Post::count() }}</p>
                    </div>
                </div>

                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'manager')
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-6 flex items-center gap-4">
                    <div class="p-3 sm:p-4 rounded-full flex items-center justify-center shrink-0" style="background-color: #fef3c7; color: #d97706;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-500 font-medium mb-1">На модерации</p>
                        <p class="text-xl sm:text-2xl font-bold text-[#654D43] leading-none">{{ \App\Models\Post::where('status', 'pending')->count() }}</p>
                    </div>
                </div>
                @endif

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-6 flex items-center gap-4">
                    <div class="p-3 sm:p-4 rounded-full flex items-center justify-center shrink-0" style="background-color: #f1e4e2; color: #654D43;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-500 font-medium mb-1">Ваш доступ</p>
                        <p class="text-xl sm:text-2xl font-bold text-[#654D43] capitalize leading-none">{{ Auth::user()->role }}</p>
                    </div>
                </div>

            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5 sm:p-6">
                <h4 class="text-base sm:text-lg font-bold text-[#654D43] mb-4">Быстрые действия</h4>
                
                <div class="flex flex-wrap gap-3">
                    
                    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'manager')
                        <a href="{{ route('moderation.index') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-lg font-bold transition hover:opacity-90"
                           style="background-color: #654D43; color: white;">
                            Очередь модерации
                        </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'manager' || Auth::user()->role === 'author')
                        <a href="{{ route('posts.create') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-lg font-bold transition hover:opacity-90"
                           style="background-color: #B08A7F; color: white;">
                            + Добавить новость
                        </a>
                    @endif
                    
                    <a href="{{ route('profile.edit') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-lg font-bold border transition hover:opacity-90"
                       style="background-color: #f7ebe8; color: #654D43; border-color: #e3cece;">
                        Настроить профиль
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-lg font-bold border-2 transition hover:opacity-90"
                           style="background-color: white; color: #654D43; border-color: #654D43;">
                            Админ-панель
                        </a>
                        <a href="{{ route('admin.applications') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-lg font-bold transition hover:opacity-90"
                           style="background-color: #f59e0b; color: white;">
                            Заявки
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
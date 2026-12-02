<x-app-layout>
    <div class="py-12 bg-cream min-h-screen relative" style="background-color: #F9F3E5;">
        
        <style>
            .left-side-block {
                display: none; 
            }
            @media (min-width: 768px) {
                .left-side-block {
                    display: block;
                    position: fixed;
                    left: 14px;         
                    top: 204px;         
                    width: 460px;      
                    z-index: 50;
                }
            }

            .soft-edge-block {
                border-radius: 35px;
                padding: 62px;
                box-shadow: inset 0 0 40px 30px #F9F3E5;
            }

        </style>

        <div style="max-width: 1400px; margin: 0 auto; padding: 0 28px; position: relative;">
            
            <div class="left-side-block">
                <div class="space-y-6">
                    
                    <div class="soft-edge-block text-center" 
                         style="background-color: #C7C2AF; color: #654D43;">
                        <h3 class="text-xl font-serif font-bold mb-3 leading-tight">Хотите стать частью команды?</h3>
                        <p class="text-sm mb-5 leading-relaxed opacity-90">
                            Мы всегда рады новым авторам и менеджерам. Оставьте заявку!
                        </p>
                        
                        <a href="mailto:manager@example.com" class="inline-block w-full py-3 rounded-lg font-bold text-sm transition hover:opacity-80" style="background-color: #654D43; color: #F9F3E5;">
                            Написать нам
                        </a>

                        <div class="mt-5 pt-5 border-t" style="border-color: rgba(101, 77, 67, 0.2);">
                            <p class="text-xs opacity-80 mb-1">Или пишите на почту:</p>
                            <a href="mailto:manager@example.com" class="text-sm font-bold hover:underline">novovesti@example.com</a>
                        </div>
                    </div>

                    <div class="soft-edge-block" 
                         style="background-color: #C7C2AF; color: #654D43;">
                        <h3 class="text-lg font-serif font-bold mb-2">О проекте</h3>
                        <p class="text-sm leading-relaxed opacity-90">
                            «Тёплые вести» — независимый новостной блог.
                        </p>
                    </div>

                </div>
            </div>

            <div style="max-width: 800px; margin: 0 auto; position: relative; z-index: 10;">
                
                <div class="block md:hidden mb-8">
                    <div class="soft-edge-block text-center" style="background-color: #C7C2AF; color: #654D43;">
                        <h3 class="text-lg font-serif font-bold mb-2">Хотите стать частью команды?</h3>
                        <a href="mailto:manager@example.com" class="inline-block w-full py-2 rounded-lg font-bold text-xs mt-2" style="background-color: #654D43; color: #F9F3E5;">Написать нам</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-2xl">{{ session('success') }}</div>
                @endif

                @forelse($posts as $post)
                    <article class="relative group rounded-[2.5rem] mb-12" 
                             style="position: relative; background: radial-gradient(circle at center, #FFE8D6 40%, rgba(255,232,214,0.5) 80%, #F9F3E5 100%); padding: 40px 30px 30px 30px;">
                        
                        <button onclick="toggleLike(this)" class="absolute z-20 text-chocolate hover:scale-110 transition-transform bg-white/80 backdrop-blur-md p-2 rounded-full shadow-sm"
                                style="top: 15px; right: 15px;">
                            <svg class="w-6 h-6 heart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>

                        @if($post->image)
                            <div class="w-full h-[400px] overflow-hidden rounded-2xl mb-6 mt-4">
                                <img src="{{ asset('uploads/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                            </div>
                        @endif

                        <div class="px-2">
                            <h3 class="text-3xl font-bold text-chocolate leading-tight mb-3">
                                {{ $post->title }}
                            </h3>
                            
                            <p class="text-sm text-dusty-pink font-medium mb-4">
                                Автор: {{ $post->user->name }} | Дата: {{ $post->created_at->format('d.m.Y H:i') }}
                            </p>

                            <div class="text-chocolate/80 text-base leading-8 mb-6">
                                <span id="short-text-{{ $post->id }}">
                                    {{ Str::limit(strip_tags($post->content), 180) }}
                                </span>
                                
                                <div id="full-text-{{ $post->id }}" class="hidden space-y-4">
                                    {!! nl2br(e($post->content)) !!}
                                </div>

                                <button onclick="toggleText({{ $post->id }})" id="toggle-btn-{{ $post->id }}" class="text-chocolate font-bold hover:underline transition mt-2 block">
                                    Читать далее
                                </button>
                            </div>

                            @auth
                                @if(Auth::id() === $post->user_id || in_array(Auth::user()->role, ['admin', 'manager']))
                                    <div class="flex items-center gap-3 pt-5 border-t border-olive-beige/40">
                                        <a href="{{ route('posts.edit', $post) }}" class="bg-white text-chocolate px-5 py-2 rounded-full font-medium text-sm hover:bg-olive-beige transition">
                                            Редактировать
                                        </a>
                                        <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Удалить новость?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-100 text-red-600 px-5 py-2 rounded-full font-medium text-sm hover:bg-red-200 transition">
                                                Удалить
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </article>
                @empty
                    <div class="rounded-[2.5rem] p-8 text-center text-chocolate" 
                         style="background: radial-gradient(circle at center, #FFE8D6 40%, rgba(255,232,214,0.5) 80%, #F9F3E5 100%);">
                        Пока новостей нет. Будьте первым, кто добавит новость!
                    </div>
                @endforelse
            </div>
            
        </div>
    </div>

    <script>
        function toggleText(postId) {
            const shortText = document.getElementById('short-text-' + postId);
            const fullText = document.getElementById('full-text-' + postId);
            const btn = document.getElementById('toggle-btn-' + postId);

            if (fullText.classList.contains('hidden')) {
                shortText.classList.add('hidden');
                fullText.classList.remove('hidden');
                btn.textContent = 'Свернуть';
            } else {
                shortText.classList.remove('hidden');
                fullText.classList.add('hidden');
                btn.textContent = 'Читать далее';
            }
        }

        function toggleLike(button) {
            const icon = button.querySelector('.heart-icon');
            const isLiked = icon.classList.contains('text-red-500');

            if (isLiked) {
                icon.classList.remove('text-red-500', 'fill-red-500');
                icon.classList.add('text-chocolate');
                icon.setAttribute('fill', 'none');
            } else {
                icon.classList.remove('text-chocolate');
                icon.classList.add('text-red-500', 'fill-red-500');
                icon.setAttribute('fill', 'currentColor');
            }
        }
    </script>
</x-app-layout>
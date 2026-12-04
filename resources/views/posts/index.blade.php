<x-app-layout>
    <div class="py-8 sm:py-12 bg-cream min-h-screen relative" style="background-color: #F9F3E5;">
        
        <style>
            .news-card {
                position: relative;
                padding-bottom: 2rem; 
                margin-bottom: 2rem;  
            }

            .news-card:not(:last-child)::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 10%;     
                right: 10%;   
                height: 2px;
                background-color: #654D43;
                opacity: 0.4; 
                border-radius: 999px;
            }
        </style>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-2xl">{{ session('success') }}</div>
            @endif

            @forelse($posts as $post)
                <article class="news-card">
                    
                    <div class="relative mb-6">
                        @if($post->image)
                            <div class="w-full h-56 sm:h-72 md:h-80 overflow-hidden rounded-2xl">
                                <img src="{{ asset('uploads/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                    </div>

                    <div class="px-1 sm:px-2">
                        <h3 class="text-2xl sm:text-3xl font-bold text-chocolate leading-tight mb-2 sm:mb-3">
                            {{ $post->title }}
                        </h3>
                        
                        <p class="text-xs sm:text-sm text-dusty-pink font-medium mb-4">
                            Автор: {{ $post->user->name }} | Дата: {{ $post->created_at->format('d.m.Y H:i') }}
                        </p>

                        <div class="text-chocolate/90 text-base sm:text-lg font-medium leading-relaxed mb-6">
                            <span id="short-text-{{ $post->id }}">
                                {{ Str::limit(strip_tags($post->content), 200) }}
                            </span>
                            
                            <div id="full-text-{{ $post->id }}" class="hidden space-y-4">
                                {!! nl2br(e($post->content)) !!}
                            </div>

                            <button onclick="toggleText({{ $post->id }})" id="toggle-btn-{{ $post->id }}" class="text-chocolate font-bold hover:underline transition mt-3 block text-base">
                                Читать далее
                            </button>
                        </div>

                        @auth
                            @if(Auth::id() === $post->user_id || in_array(Auth::user()->role, ['admin', 'manager']))
                                <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-olive-beige/40">
                                    <a href="{{ route('posts.edit', $post) }}" class="bg-white text-chocolate px-4 py-2 rounded-full font-medium text-sm hover:bg-olive-beige transition">
                                        Редактировать
                                    </a>
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Удалить новость?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-100 text-red-600 px-4 py-2 rounded-full font-medium text-sm hover:bg-red-200 transition">
                                            Удалить
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                </article>
            @empty
                <div class="rounded-[2rem] p-8 text-center text-chocolate" 
                     style="background: radial-gradient(circle at center, #FFE8D6 40%, rgba(255,232,214,0.5) 80%, #F9F3E5 100%);">
                    Пока новостей нет. Будьте первым, кто добавит новость!
                </div>
            @endforelse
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
    </script>
</x-app-layout>
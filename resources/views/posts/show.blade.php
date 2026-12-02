<x-app-layout>
    <div class="py-12 bg-cream min-h-screen">
        <div class="max-w-3xl mx-auto px-4">
            
            <!-- Кнопка "Назад" -->
            <a href="{{ route('posts.index') }}" class="inline-flex items-center text-chocolate hover:text-dusty-pink transition mb-6 font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Вернуться к новостям
            </a>

            <article class="bg-peach rounded-[2.5rem] p-8 shadow-[0_20px_50px_-12px_rgba(101,77,67,0.15)] border border-white/40 relative">
                
                <!-- Заголовок -->
                <h1 class="text-4xl font-bold text-chocolate leading-tight mb-4 font-serif-custom">
                    {{ $post->title }}
                </h1>
                
                <!-- Мета-информация -->
                <p class="text-sm text-dusty-pink font-medium mb-6 pb-6 border-b border-olive-beige/40">
                    Автор: {{ $post->user->name }} | Дата: {{ $post->created_at->format('d.m.Y H:i') }}
                </p>

                <!-- Теги -->
                @if($post->tags->count() > 0)
                    <div class="mb-6 flex gap-2 flex-wrap">
                        @foreach($post->tags as $tag)
                            <a href="{{ route('posts.index', ['search' => $tag->name]) }}" class="px-3 py-1 bg-white/60 text-chocolate rounded-full text-sm font-bold hover:bg-white transition">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <!-- Картинка -->
                @if($post->image)
                    <div class="w-full mb-8 overflow-hidden rounded-2xl">
                        <img src="{{ asset('uploads/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-auto object-cover">
                    </div>
                @endif

                <!-- Полный текст -->
                <div class="text-chocolate/90 text-lg leading-relaxed space-y-4">
                    {!! nl2br(e($post->content)) !!}
                </div>

                <!-- Кнопки управления (если автор или админ) -->
                @auth
                    @if(Auth::id() === $post->user_id || in_array(Auth::user()->role, ['admin', 'manager']))
                        <div class="flex items-center gap-3 pt-8 mt-8 border-t border-olive-beige/40">
                            <a href="{{ route('posts.edit', $post) }}" class="bg-white text-chocolate px-6 py-2 rounded-full font-medium hover:bg-olive-beige transition">
                                Редактировать
                            </a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Удалить новость?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-100 text-red-600 px-6 py-2 rounded-full font-medium hover:bg-red-200 transition">
                                    Удалить
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </article>
        </div>
    </div>
</x-app-layout>
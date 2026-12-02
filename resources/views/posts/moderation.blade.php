<x-app-layout>
    <div class="bg-cream py-8 border-b border-olive-beige/30">
        <div class="max-w-3xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-chocolate font-serif-custom">Очередь модерации</h2>
        </div>
    </div>

    <div class="py-12 bg-cream min-h-screen">
        <div class="max-w-3xl mx-auto px-4">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-2xl">{{ session('success') }}</div>
            @endif

            @forelse($posts as $post)
                <article class="bg-peach rounded-[2rem] p-6 shadow-sm mb-8">
                    <h3 class="text-2xl font-bold text-chocolate mb-2">{{ $post->title }}</h3>
                    <p class="text-sm text-dusty-pink mb-4">
                        Автор: {{ $post->user->name }} | Дата: {{ $post->created_at->format('d.m.Y H:i') }}
                    </p>
                    
                    @if($post->image)
                        <div class="mb-4">
                            <img src="{{ asset('uploads/' . $post->image) }}" alt="{{ $post->title }}" class="w-full max-h-96 object-cover rounded-[1.5rem]">
                        </div>
                    @endif

                    @if($post->tags->count() > 0)
                        <div class="mb-4 flex gap-2 flex-wrap">
                            @foreach($post->tags as $tag)
                                <span class="px-3 py-1 bg-white text-chocolate rounded-full text-xs font-bold">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif
                    
                    <p class="text-chocolate/80 mb-6">{{ $post->content }}</p>

                    <div class="flex flex-wrap gap-4 pt-4 border-t border-olive-beige/50">
                        <a href="{{ route('posts.edit', $post) }}" class="bg-white text-chocolate px-5 py-2 rounded-full font-bold text-sm hover:bg-olive-beige transition">
                            ✎ Редактировать
                        </a>

                        <form action="{{ route('posts.approve', $post) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-500 text-white px-5 py-2 rounded-full font-bold text-sm hover:bg-green-600 transition">
                                ✓ Одобрить
                            </button>
                        </form>

                        <form action="{{ route('posts.reject', $post) }}" method="POST" onsubmit="return confirm('Отклонить новость?');">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-5 py-2 rounded-full font-bold text-sm hover:bg-red-600 transition">
                                ✕ Отклонить
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="bg-peach rounded-[2rem] p-8 text-center text-chocolate">
                    Нет новостей на модерации.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <div class="bg-cream py-6 sm:py-8 border-b border-olive-beige/30">
        <div class="max-w-3xl mx-auto px-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="text-2xl sm:text-3xl font-bold text-chocolate font-serif-custom">Мои новости</h2>
            
            <a href="{{ route('posts.create') }}" class="w-full sm:w-auto text-center bg-dusty-pink text-white px-6 py-2 rounded-full font-semibold hover:bg-opacity-90 transition">
                + Создать новость
            </a>
        </div>
    </div>

    <div class="py-8 sm:py-12 bg-cream min-h-screen">
        <div class="max-w-3xl mx-auto px-4">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-2xl">{{ session('success') }}</div>
            @endif

            @forelse($posts as $post)
                <div class="bg-peach rounded-[2rem] p-5 sm:p-6 shadow-sm mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h3 class="text-lg sm:text-xl font-bold text-chocolate mb-2">{{ $post->title }}</h3>
                        <p class="text-xs sm:text-sm text-dusty-pink">
                            Дата: {{ $post->created_at->format('d.m.Y H:i') }} | 
                            Статус: 
                            @if($post->status === 'published')
                                <span class="text-green-600 font-bold">Опубликовано</span>
                            @elseif($post->status === 'pending')
                                <span class="text-yellow-600 font-bold">На модерации</span>
                            @elseif($post->status === 'rejected')
                                <span class="text-red-600 font-bold">Отклонено</span>
                            @else
                                <span class="text-chocolate/60 font-bold">Черновик</span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="flex flex-wrap gap-2 w-full md:w-auto">
                        <a href="{{ route('posts.edit', $post) }}" class="flex-1 md:flex-none text-center bg-white text-chocolate px-4 py-2 rounded-full text-sm font-medium hover:bg-olive-beige transition">Редактировать</a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Удалить?');" class="flex-1 md:flex-none m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-400 text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-red-500 transition">Удалить</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-peach rounded-[2rem] p-8 text-center text-chocolate">
                    У вас пока нет новостей.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
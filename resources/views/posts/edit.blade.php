<x-app-layout>
    <div class="bg-cream py-6 sm:py-8 border-b border-olive-beige/30">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <h2 class="text-2xl sm:text-3xl font-bold text-chocolate font-serif-custom">Редактировать новость</h2>
        </div>
    </div>

    <div class="py-8 sm:py-12 bg-cream min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <div class="bg-peach rounded-[2rem] p-5 sm:p-8 shadow-sm">
                <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-5 sm:mb-6">
                        <label class="block text-chocolate font-bold mb-2 text-sm sm:text-base">Заголовок</label>
                        <input type="text" name="title" class="w-full bg-white border-none rounded-xl px-4 py-3 text-chocolate text-sm sm:text-base focus:ring-2 focus:ring-dusty-pink" required value="{{ old('title', $post->title) }}">
                        @error('title') <span class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-5 sm:mb-6">
                        <label class="block text-chocolate font-bold mb-2 text-sm sm:text-base">Текст новости</label>
                        <textarea name="content" rows="8" class="w-full bg-white border-none rounded-xl px-4 py-3 text-chocolate text-sm sm:text-base focus:ring-2 focus:ring-dusty-pink" required>{{ old('content', $post->content) }}</textarea>
                        @error('content') <span class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-5 sm:mb-6">
                        <label class="block text-chocolate font-bold mb-2 text-sm sm:text-base">Текущая картинка</label>
                        @if($post->image)
                            <img src="{{ asset('uploads/' . $post->image) }}" class="w-full sm:w-48 h-auto object-cover mb-4 rounded-xl shadow">
                        @else
                            <p class="text-sm text-chocolate/60 mb-2">Картинки нет</p>
                        @endif
                        
                        <label class="block text-chocolate font-bold mb-2 mt-4 text-sm sm:text-base">Заменить картинку</label>
                        <input type="file" name="image" class="w-full bg-white border-none rounded-xl px-4 py-2 text-xs sm:text-sm text-chocolate file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-olive-beige file:text-chocolate hover:file:bg-chocolate hover:file:text-cream transition">
                        @error('image') <span class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6 sm:mb-8">
                        <label class="block text-chocolate font-bold mb-2 text-sm sm:text-base">Теги (через запятую)</label>
                        <input type="text" name="tags" class="w-full bg-white border-none rounded-xl px-4 py-3 text-chocolate text-sm sm:text-base focus:ring-2 focus:ring-dusty-pink" placeholder="спорт, политика, новости" 
                               value="{{ old('tags', $post->tags->pluck('name')->implode(', ')) }}">
                        @error('tags') <span class="text-red-500 text-xs sm:text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row justify-end gap-3 sm:gap-4">
                        <a href="{{ route('posts.index') }}" class="bg-white text-chocolate px-6 py-3 rounded-full font-bold hover:bg-olive-beige transition text-center text-sm sm:text-base w-full sm:w-auto">
                            Отмена
                        </a>
                        <button type="submit" class="bg-chocolate text-cream px-6 py-3 rounded-full font-bold hover:bg-opacity-90 transition text-center text-sm sm:text-base w-full sm:w-auto">
                            Сохранить изменения
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
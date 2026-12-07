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

                    <div class="flex flex-wrap items-center justify-end gap-3 mt-8">
                        
                        <a href="{{ route('posts.index') }}" style="background-color: #f1e4e2; color: #654D43; padding: 10px 24px; border-radius: 20px; font-weight: bold; text-decoration: none; transition: 0.3s;" onmouseover="this.style.backgroundColor='#e3cece'" onmouseout="this.style.backgroundColor='#f1e4e2'">
                            Отмена
                        </a>

                        <button type="submit" name="action" value="save" style="background-color: #654D43; color: white; padding: 10px 24px; border-radius: 20px; font-weight: bold; cursor: pointer; border: none; transition: 0.3s;" onmouseover="this.style.backgroundColor='#4a3b39'" onmouseout="this.style.backgroundColor='#654D43'">
                            Сохранить изменения
                        </button>

                        <button type="submit" name="action" value="pending" style="background-color: #22c55e; color: white; padding: 10px 24px; border-radius: 20px; font-weight: bold; cursor: pointer; border: none; transition: 0.3s;" onmouseover="this.style.backgroundColor='#16a34a'" onmouseout="this.style.backgroundColor='#22c55e'">
                            Отправить на модерацию
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
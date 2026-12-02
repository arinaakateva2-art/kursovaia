<x-app-layout>
    <div class="bg-cream py-8 border-b border-olive-beige/30">
        <div class="max-w-3xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-chocolate font-serif-custom">Добавить новость</h2>
        </div>
    </div>

    <div class="py-12 bg-cream min-h-screen">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-peach rounded-[2rem] p-8 shadow-sm">
                <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-chocolate font-bold mb-2">Заголовок</label>
                        <input type="text" name="title" class="w-full bg-white border-none rounded-xl px-4 py-3 text-chocolate focus:ring-2 focus:ring-dusty-pink" required value="{{ old('title') }}">
                        @error('title') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-chocolate font-bold mb-2">Текст новости</label>
                        <textarea name="content" rows="10" class="w-full bg-white border-none rounded-xl px-4 py-3 text-chocolate focus:ring-2 focus:ring-dusty-pink" required>{{ old('content') }}</textarea>
                        @error('content') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-chocolate font-bold mb-2">Картинка (необязательно)</label>
                        <input type="file" name="image" class="w-full bg-white border-none rounded-xl px-4 py-3 text-chocolate">
                        @error('image') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-8">
                        <label class="block text-chocolate font-bold mb-2">Теги (через запятую)</label>
                        <input type="text" name="tags" class="w-full bg-white border-none rounded-xl px-4 py-3 text-chocolate focus:ring-2 focus:ring-dusty-pink" placeholder="спорт, политика, новости" value="{{ old('tags') }}">
                    </div>

                    <div class="flex flex-wrap justify-end gap-4">
                        <button type="submit" name="action" value="draft" class="bg-white text-chocolate px-6 py-3 rounded-full font-bold hover:bg-olive-beige transition">
                            Сохранить черновик
                        </button>
                        <button type="submit" name="action" value="pending" class="bg-chocolate text-cream px-6 py-3 rounded-full font-bold hover:bg-opacity-90 transition">
                            Отправить на модерацию
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
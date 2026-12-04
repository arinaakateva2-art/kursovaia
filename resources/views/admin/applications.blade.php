<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Заявки на вступление') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-cream min-h-screen" style="background-color: #F9F3E5;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="border-b bg-[#f7ebe8] text-[#5c4441]">
                                <th class="p-4 font-bold">Имя</th>
                                <th class="p-4 font-bold w-1/2">Сообщение</th>
                                <th class="p-4 font-bold whitespace-nowrap">Дата</th>
                                <th class="p-4 font-bold text-center">Статус</th>
                                <th class="p-4 font-bold text-center">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $app)
                            <tr class="border-b hover:bg-[#f7ebe8] transition">
                                <td class="p-4 font-bold whitespace-nowrap">{{ $app->name }}</td>
                                <td class="p-4 text-sm text-gray-700 leading-relaxed max-w-md">
                                    {{ $app->message }}
                                </td>
                                <td class="p-4 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $app->created_at->format('d.m.Y H:i') }}
                                </td>
                                <td class="p-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold 
                                        @if($app->status === 'pending') bg-yellow-100 text-yellow-700 
                                        @elseif($app->status === 'approved') bg-green-100 text-green-700 
                                        @else bg-red-100 text-red-700 @endif">
                                        
                                        @if($app->status === 'pending')
                                            На рассмотрении
                                        @elseif($app->status === 'approved')
                                            Одобрено
                                        @elseif($app->status === 'rejected')
                                            Отклонено
                                        @else
                                            {{ $app->status }}
                                        @endif
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    @if($app->status === 'pending')
                                        <div class="flex items-center justify-center gap-2">
                                            <button onclick="openModal({{ $app->id }}, 'approved')" class="bg-green-500 text-white px-4 py-1.5 rounded-lg text-sm font-bold hover:bg-green-600 transition">Да</button>
                                            <button onclick="openModal({{ $app->id }}, 'rejected')" class="bg-red-500 text-white px-4 py-1.5 rounded-lg text-sm font-bold hover:bg-red-600 transition">Нет</button>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-sm">Обработано</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-500">Заявок пока нет.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <div x-data="{ show: false, applicationId: null, action: '' }" 
         x-show="show" 
         x-cloak 
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
         style="display: none;"
         @open-modal.window="show = true; applicationId = $event.detail.id; action = $event.detail.action">
        
        <div class="bg-white rounded-2xl p-6 w-full shadow-2xl transform transition-all" 
             style="max-width: 500px;"
             @click.away="show = false">
            
            <h3 class="text-xl font-bold text-[#654D43] mb-4" 
                x-text="action === 'approved' ? 'Одобрить заявку' : 'Отклонить заявку'"></h3>
            
            <form :action="`/admin/applications/${applicationId}/update`" method="POST">
                @csrf
                @method('PATCH')
                
                <input type="hidden" name="status" :value="action">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Пояснительная записка (для пользователя)</label>
                    <textarea name="admin_comment" rows="4" 
                              class="w-full rounded-xl border-gray-300 focus:border-[#654D43] focus:ring-[#654D43] text-sm" 
                              placeholder="Напишите причину или напутствие..."></textarea>
                </div>
                
                <div class="flex items-center justify-end gap-3 mt-6">
                    <button type="button" @click="show = false" 
                            class="px-5 py-2.5 text-white rounded-xl font-medium transition hover:opacity-90 shadow-sm"
                            style="background-color: #B08A7F;">
                        Отмена
                    </button>
                    <button type="submit" 
                            class="px-5 py-2.5 text-white rounded-xl font-bold transition hover:opacity-90 shadow-sm"
                            style="background-color: #654D43;">
                        Подтвердить
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id, action) {
            window.dispatchEvent(new CustomEvent('open-modal', {
                detail: { id: id, action: action }
            }));
        }
    </script>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#5c4441] leading-tight">
            {{ __('Админ-панель') }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12 bg-cream min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-6">
                
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                    <h3 class="text-lg font-bold text-[#5c4441]">Управление пользователями</h3>
                  
                    <a href="{{ route('admin.applications') }}" class="w-full sm:w-auto text-center bg-[#f59e0b] text-white px-4 py-2 rounded-lg font-bold hover:opacity-90 transition">
                        Заявки на вступление
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse table-auto min-w-[600px]">
                        <thead>
                            <tr class="border-b-2 border-gray-100 text-center">
                                <th class="py-3 px-4 text-[#5c4441] font-semibold text-sm w-1/4 text-left">Имя / Email</th>
                                <th class="py-3 px-4 text-[#5c4441] font-semibold text-sm w-1/4">Роль</th>
                                <th class="py-3 px-4 text-[#5c4441] font-semibold text-sm w-1/4">Статус</th>
                                <th class="py-3 px-4 text-[#5c4441] font-semibold text-sm w-1/4">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                @php $isMe = (Auth::id() === $user->id); @endphp
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition text-center">
                                    <td class="py-3 px-4 text-left">
                                        <div class="font-medium text-gray-800">{{ $user->name }}</div>
                                        <div class="text-gray-500 text-xs sm:text-sm">{{ $user->email }}</div>
                                    </td>
                                    
                                    <td class="py-3 px-4">
                                        <div class="flex justify-center">
                                            <form action="{{ route('admin.users.role', $user->id) }}" method="POST" class="flex items-center gap-2 m-0">
                                                @csrf
                                                <select name="role" {{ $isMe ? 'disabled' : '' }} class="border border-gray-300 rounded-md text-xs sm:text-sm py-1.5 pl-2 pr-6 bg-white focus:outline-none disabled:bg-gray-100 disabled:text-gray-400">
                                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Пользователь</option>
                                                    <option value="author" {{ $user->role === 'author' ? 'selected' : '' }}>Автор</option>
                                                    <option value="manager" {{ $user->role === 'manager' ? 'selected' : '' }}>Менеджер</option>
                                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Администратор</option>
                                                </select>
                                                @if(!$isMe)
                                                    <button type="submit" class="bg-[#7a5c58] text-white px-2 py-1.5 rounded-md text-xs font-semibold hover:bg-[#5c4441] transition">ОК</button>
                                                @endif
                                            </form>
                                        </div>
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <div class="flex justify-center">
                                            @if(isset($user->status) && $user->status === 'blocked')
                                                <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Заблокирован</span>
                                            @else
                                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Активен</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <div class="flex justify-center">
                                            @if($isMe)
                                                <span class="text-gray-400 text-xs italic">Это вы</span>
                                            @else
                                                <form action="{{ route('admin.users.block', $user->id) }}" method="POST" class="m-0">
                                                    @csrf @method('PATCH')
                                                    @if(isset($user->status) && $user->status === 'blocked')
                                                        <button type="submit" class="bg-[#f1e4e2] text-[#5c4441] border border-[#e3cece] px-3 py-1.5 rounded-md text-xs font-semibold hover:bg-[#e3cece] transition">Разблокировать</button>
                                                    @else
                                                        <button type="submit" class="bg-[#7a5c58] text-white px-3 py-1.5 rounded-md text-xs font-semibold hover:bg-[#5c4441] transition">Заблокировать</button>
                                                    @endif
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
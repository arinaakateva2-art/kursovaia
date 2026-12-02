<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#5c4441] leading-tight">
            {{ __('Админ-панель') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-[#5c4441] mb-6">Управление пользователями</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse table-auto">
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
                                        <div class="text-gray-500 text-sm">{{ $user->email }}</div>
                                    </td>
                                    
                                    <td class="py-3 px-4">
                                        <div class="flex justify-center">
                                            <form action="{{ route('admin.users.role', $user->id) }}" method="POST" class="flex items-center gap-2 m-0">
                                                @csrf
                                                <select name="role" {{ $isMe ? 'disabled' : '' }} 
                                                        class="border border-gray-300 rounded-md text-sm py-1.5 pl-3 pr-8 bg-white focus:outline-none focus:border-[#7a5c58] disabled:bg-gray-100 disabled:text-gray-400 appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%237a5c58%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E')] bg-no-repeat bg-[right_0.5rem_center] bg-[length:0.65em_auto]">
                                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Пользователь</option>
                                                    <option value="author" {{ $user->role === 'author' ? 'selected' : '' }}>Автор</option>
                                                    <option value="manager" {{ $user->role === 'manager' ? 'selected' : '' }}>Менеджер</option>
                                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Администратор</option>
                                                </select>
                                                @if(!$isMe)
                                                    <button type="submit" class="bg-[#7a5c58] text-white px-3 py-1.5 rounded-md text-sm font-semibold hover:bg-[#5c4441] transition whitespace-nowrap">
                                                        ОК
                                                    </button>
                                                @endif
                                            </form>
                                        </div>
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <div class="flex justify-center">
                                            @if(isset($user->status) && $user->status === 'blocked')
                                                <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Заблокирован</span>
                                            @else
                                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Активен</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <div class="flex justify-center">
                                            @if($isMe)
                                                <span class="text-gray-400 text-sm italic">Это вы</span>
                                            @else
                                                <form action="{{ route('admin.users.block', $user->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    @if(isset($user->status) && $user->status === 'blocked')
                                                        <button type="submit" class="bg-[#f1e4e2] text-[#5c4441] border border-[#e3cece] px-3 py-1.5 rounded-md text-sm font-semibold hover:bg-[#e3cece] transition whitespace-nowrap">
                                                            Разблокировать
                                                        </button>
                                                    @else
                                                        <button type="submit" class="bg-[#7a5c58] text-white px-3 py-1.5 rounded-md text-sm font-semibold hover:bg-[#5c4441] transition whitespace-nowrap">
                                                            Заблокировать
                                                        </button>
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
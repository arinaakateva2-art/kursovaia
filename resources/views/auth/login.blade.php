<x-guest-layout>
    <h2 class="text-2xl text-center mb-6" style="color: #F9F3E5; font-family: 'Playfair Display', serif;">Авторизация</h2>

    <form method="POST" action="{{ route('login') }}" autocomplete="off">
        @csrf

        <div class="mb-4">
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="off"
                   placeholder="Электронная почта"
                   class="w-full rounded-full px-5 py-3 border-none focus:outline-none text-sm sm:text-base"
                   style="background-color: #F9F3E5; color: #654D43; box-shadow: none;">
            @error('email') <span class="text-xs mt-1 block" style="color: #F9F3E5;">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Пароль"
                   class="w-full rounded-full px-5 py-3 border-none focus:outline-none text-sm sm:text-base"
                   style="background-color: #F9F3E5; color: #654D43; box-shadow: none;">
            @error('password') <span class="text-xs mt-1 block" style="color: #F9F3E5;">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center mb-8 mt-6">
            <div class="relative flex items-center justify-center">
                <input id="remember_me" type="checkbox" name="remember" 
                       class="peer appearance-none cursor-pointer rounded-md transition-all duration-200"
                       style="width: 22px; height: 22px; border: 2px solid #F9F3E5; background-color: #B08A7F; box-shadow: none; margin: 0;">
                <svg class="absolute w-3 h-3 text-[#F9F3E5] hidden peer-checked:block pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <label for="remember_me" class="cursor-pointer text-sm" style="color: #F9F3E5; margin-left: 10px;">
                Запомнить меня
            </label>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">
            <a class="underline text-sm hover:opacity-80 order-2 sm:order-1" style="color: #F9F3E5;" href="{{ route('register') }}">
                Зарегистрироваться
            </a>

            <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-full text-sm font-bold shadow-sm hover:opacity-90 order-1 sm:order-2" 
                    style="background-color: #F9F3E5; color: #654D43;">
                Войти
            </button>
        </div>
    </form>
</x-guest-layout>
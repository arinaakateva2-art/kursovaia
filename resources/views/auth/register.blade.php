<x-guest-layout>
    <h2 class="text-2xl text-center mb-6" style="color: #F9F3E5; font-family: 'Playfair Display', serif;">Регистрация</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4">
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Имя"
                   class="w-full rounded-full px-5 py-3 border-none focus:outline-none text-sm sm:text-base"
                   style="background-color: #F9F3E5; color: #654D43; box-shadow: none;">
            @error('name') <span class="text-xs mt-1 block" style="color: #F9F3E5;">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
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

        <div class="mb-4">
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Проверка пароля"
                   class="w-full rounded-full px-5 py-3 border-none focus:outline-none text-sm sm:text-base"
                   style="background-color: #F9F3E5; color: #654D43; box-shadow: none;">
            @error('password_confirmation') <span class="text-xs mt-1 block" style="color: #F9F3E5;">{{ $message }}</span> @enderror
        </div>

        @if ($errors->any())
            <div class="mt-4 p-3 rounded text-xs" style="background-color: rgba(239, 68, 68, 0.2); color: #F9F3E5;">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
        
        <script src="https://www.recaptcha.net/recaptcha/api.js?render={{ env('RECAPTCHA_SITE_KEY') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.querySelector('form');
                let isSubmitting = false;
                
                form.addEventListener('submit', function (e) {
                    if (isSubmitting) return;
                    e.preventDefault();

                    const fallback = setTimeout(function() {
                        if (!isSubmitting) {
                            isSubmitting = true;
                            form.submit();
                        }
                    }, 2000);

                    grecaptcha.ready(function() {
                        grecaptcha.execute('{{ env('RECAPTCHA_SITE_KEY') }}', {action: 'register'}).then(function(token) {
                            clearTimeout(fallback);
                            if (!isSubmitting) {
                                document.getElementById('g-recaptcha-response').value = token;
                                isSubmitting = true;
                                form.submit();
                            }
                        }).catch(function(error) {
                            console.error('Ошибка reCAPTCHA:', error);
                            clearTimeout(fallback);
                            if (!isSubmitting) {
                                isSubmitting = true;
                                form.submit();
                            }
                        });
                    });
                });
            });
        </script>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">
            <a class="underline text-sm hover:opacity-80 order-2 sm:order-1" style="color: #F9F3E5;" href="{{ route('login') }}">
                Уже зарегистрированы?
            </a>

            <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-full text-sm font-bold shadow-sm hover:opacity-90 order-1 sm:order-2" 
                    style="background-color: #F9F3E5; color: #654D43;">
                Зарегистрироваться
            </button>
        </div>
    </form>
</x-guest-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Профиль') }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12 bg-cream min-h-screen" style="background-color: #F9F3E5;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <div class="p-5 sm:p-8 shadow-lg sm:rounded-[2rem] rounded-2xl" style="background-color: #C7C2AF;">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-5 sm:p-8 shadow-lg sm:rounded-[2rem] rounded-2xl" style="background-color: #C7C2AF;">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-5 sm:p-8 shadow-lg sm:rounded-[2rem] rounded-2xl" style="background-color: #C7C2AF;">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
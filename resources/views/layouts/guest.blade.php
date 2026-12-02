<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Тёплые вести</title>
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" style="background-color: #F9F3E5; margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
        
        <div style="position: relative; background-color: #B08A7F; border-radius: 40px; width: 100%; max-width: 610px; padding: 50px 60px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin: 20px;">
            
            <a href="{{ route('posts.index') }}" 
               class="absolute hover:opacity-70 transition"
               style="top: 20px; right: 25px; color: #F9F3E5; text-decoration: none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </a>

            {{ $slot }}
        </div>

    </body>
</html>
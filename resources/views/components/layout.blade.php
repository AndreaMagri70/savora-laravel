@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' · Savora' : 'Savora · Cook something wonderful' }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-stone-50 font-sans text-stone-800 antialiased">
    <header class="sticky top-0 z-10 border-b border-stone-200 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
            <a href="{{ route('home') }}" class="font-display text-2xl font-bold text-brand-600">Savora</a>
            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('recipes.index') }}" class="hover:text-brand-600">Recipes</a>

                @auth
                <div class="flex items-center gap-3 whitespace-nowrap text-sm font-medium sm:gap-5">

                    <a href="{{ route('recipes.create') }}"
                        class="rounded-full bg-brand-600 px-4 py-2 text-white hover:bg-brand-700">
                        Share a recipe
                    </a>

                    <a href="{{ route('users.recipes', auth()->user()) }}"
                        class="hidden hover:text-brand-600 sm:inline">
                        {{ auth()->user()->name }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-stone-500 hover:text-brand-600">Log out</button>
                    </form>

                    @endauth
                    @guest
                    <a href="{{ route('login') }}" class="hover:text-brand-600">Log in</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-brand-600 px-4 py-2 text-white hover:bg-brand-700">Sign up</a>
                    @endguest
                </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        @if (session('status'))
        <p class="mb-8 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 ring-1 ring-emerald-200">
            {{ session('status') }}
        </p>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-stone-200 py-8 text-center text-sm text-stone-500">
        Savora · Built with Laravel {{ app()->version() }}
    </footer>
</body>

</html>
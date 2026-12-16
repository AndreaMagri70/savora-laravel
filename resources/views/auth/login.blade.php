<x-layout title="Log in">
    <div class="mx-auto max-w-md rounded-3xl bg-white p-8 shadow-sm ring-1 ring-stone-200">
        <h1 class="font-display text-3xl font-bold">Welcome back</h1>
        <p class="mt-2 text-stone-500">Log in to share and save recipes.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
            @csrf

            <x-input label="Email" name="email" type="email" required autofocus />
            <x-input label="Password" name="password" type="password" required />

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" class="size-4 rounded accent-brand-600">

                Remember me
            </label>

            <x-button>Log in</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-500">
            New to Savora?
            <a href="{{ route('register') }}" class="font-semibold text-brand-600
               hover:underline">Create an account</a>
        </p>
    </div>
</x-layout>
<x-layout title="Sign up">
    <div class="mx-auto max-w-md rounded-3xl bg-white p-8 shadow-sm ring-1 ring-stone-200">
        <h1 class="font-display text-3xl font-bold">Join Savora</h1>
        <p class="mt-2 text-stone-500">Share your recipes and save the ones you love.</p>

        <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5 p-8">
            @csrf

            <x-input label="Your name" name="name" required autofocus />
            <x-input label="Email" name="email" type="email" required />
            <x-input label="Password" name="password" type="password" required />
            <x-input label="Confirm password" name="password_confirmation" type="password" required />

            <x-button>Create my account</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Log in</a>
        </p>
    </div>
</x-layout>
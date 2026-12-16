<x-layout title="Share a recipe">
    <div class="mx-auto max-w-2xl">
        <h1 class="font-display text-4xl font-bold">Share a recipe</h1>
        <p class="mt-2 text-stone-500">Show the world what you've been cooking.</p>

        <form method="POST" action="{{ route('recipes.store') }}" enctype="multipart/form-data"
              class="mt-8 space-y-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-stone-200 sm:p-8">
            @include('recipes.partials.form')

            <x-button>Publish recipe</x-button>
        </form>
    </div>
</x-layout>

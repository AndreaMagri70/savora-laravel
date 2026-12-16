<x-layout title="Edit recipe">
    <div class="mx-auto max-w-2xl">
        <h1 class="font-display text-4xl font-bold">Edit recipe</h1>
        <p class="mt-2 text-stone-500">Tweak it until it's perfect.</p>

        <form method="POST" action="{{ route('recipes.update', $recipe) }}"
              enctype="multipart/form-data"
              class="mt-8 space-y-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-stone-200 sm:p-8">
            @method('PUT')
            @include('recipes.partials.form')

            <x-button>Save changes</x-button>
        </form>
    </div>
</x-layout>

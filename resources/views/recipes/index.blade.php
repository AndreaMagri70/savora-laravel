<x-layout :title="$title ?? 'All recipes'">
    <h1 class="font-display text-4xl font-bold">{{ $title ?? 'All recipes' }}</h1>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($recipes as $recipe)
            <x-recipe-card :recipe="$recipe" />
        @empty
            <p class="text-stone-500">No recipes yet. Check back soon!</p>
        @endforelse
    </div>
</x-layout>


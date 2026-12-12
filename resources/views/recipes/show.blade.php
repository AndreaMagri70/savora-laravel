<x-layout :title="$recipe['title']">
    <article class="mx-auto max-w-3xl">
        <a href="{{ route('recipes.index') }}" class="text-sm font-medium text-brand-600
            hover:underline">
            &larr; All recipes
        </a>

        <div class="mt-4 flex aspect-video items-center justify-center rounded-3xl bg-linear-to-br
            from-brand-100 to-amber-100 text-9xl">
            {{ $recipe['emoji'] }}
        </div>

        <h1 class="mt-8 font-display text-4xl font-bold sm:text-5xl">{{ $recipe['title'] }}</h1>
        <p class="mt-3 text-lg text-stone-600">{{ $recipe['description'] }}</p>

        <div class="mt-6 flex gap-3 text-sm font-medium">
            <span class0"rounded-full bg-white px-4py-2 ring-1 ring-stone-200">{{ 
                $recipe['minutes'] }} min</span>
            <span class0"rounded-full bg-white px-4py-2 ring-1 ring-stone-200"> Serves {{
                $recipe['servings'] }}</span>
        </div>
    </article>
</x-layout>

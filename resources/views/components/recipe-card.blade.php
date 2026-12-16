@props(['recipe'])

<article class="group relative overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200 transition
        hover:-translate-y-1 hover:shadow-lg">
    <x-recipe-cover :recipe="$recipe" class="aspect-4/3">
        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-stone-700">
            {{ $recipe->category->name }}
        </span>
    </x-recipe-cover>


    <div class="p-5">
        <h3 class="font-display text-xl font-semibold group-hover:text-brand-600">
            <a href="{{ route('recipes.show', $recipe) }}" class="after:absolute after:inset-0">
                {{ $recipe->title }}
            </a>
        </h3>
        <p class="mt-2 text-sm text-stone-500">
            <a href="{{ route('categories.recipes', $recipe->category) }}"
                class="relative z-10 hover:text-brand-600 hover:underline">{{ $recipe->category->name }}</a>
            ·
            <a href="{{ route('users.recipes', $recipe->user) }}"
                class="relative z-10 hover:text-brand-600 hover:underline">{{ $recipe->user->name }}</a>
        </p>
        <p class="mt-2 text-sm text-stone-600">{{ $recipe->description }}</p>
        <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-stone-500">
            {{ $recipe->minutes }} min · Serves {{ $recipe->servings }}
        </p>
    </div>
</article>
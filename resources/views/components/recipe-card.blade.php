@props(['recipe'])

<a href="{{ route('recipes.show', $recipe['slug']) }}"
    class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200 transition
        hover:-translate-y-1 hover:shadow-lg">
    <div class="flex aspect-4/3 items-center justify-center bg-linear-to-br from-brand-100 to-
        amber-100 text-7xl">
        {{ $recipe['emoji'] }}
    </div>

    <div class="p-5">
        <h3 class="font-display text-xl font-semibold group-hover:text-brand-600">{{
            $recipe['title'] }}</h3>
        <p class="mt-2 text-sm text-stone-600">{{ $recipe['description'] }}</p>
        <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-stone-500">
            {{ $recipe['minutes'] }} min · Serves {{ $recipe['servings'] }}
        </p>
    </div>
</a>

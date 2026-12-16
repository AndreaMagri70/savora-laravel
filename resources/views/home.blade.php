<x-layout>
    <section class="rounded-3xl bg-linear-to-br from-brand-500 to-brand-700 px-6 py-16 text-center text-white sm:px-12">
        <h1 class="font-display text-4xl font-bold sm:text-6xl">
            Cook something wonderful tonight.
        </h1>
        <p class="mx-auto mt-4 max-w-xl text-lg text-brand-100">
            Discover recipes from home cooks around the world, and share your own.
        </p>
        <a href="{{ route('recipes.index') }}"
           class="mt-8 inline-block rounded-full bg-white px-6 py-3 font-semibold text-brand-700 shadow hover:bg-brand-50">
            Browse recipes
        </a>
    </section>

    <x-category-list :categories="$categories" />

    <section class="mt-14">
    <h2 class="font-display text-3xl font-semibold">Fresh from the kitchen</h2>

    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($recipes as $recipe)
            <x-recipe-card :recipe="$recipe" />
        @endforeach
    </div>

    </section>
</x-layout>

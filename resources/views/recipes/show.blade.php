<x-layout :title="$recipe->title">
    <article class="mx-auto max-w-4xl">
        <a href="{{ route('recipes.index') }}" class="text-sm font-medium text-brand-600
            hover:underline">
            &larr; All recipes
        </a>

        @can('update', $recipe)
        <div class="flex items-center gap-2 text-sm font-medium">
            <a href="{{ route('recipes.edit', $recipe) }}"
                class="rounded-full bg-white px-4 py-2 ring-1 ring-stone-200 hover:ring-brand-500">
                Edit
            </a>

            <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                onsubmit="return confirm('Delete this recipe for good?')">
                @csrf
                @method('DELETE')
                <button class="rounded-full bg-white px-4 py-2 text-red-600 ring-1 ring-stone-200
                    hover:ring-red-500">
                    Delete
                </button>
            </form>
        </div>
        @endcan


        <x-recipe-cover :recipe="$recipe" size="text-9xl" class="mt-4 aspect-video rounded-3xl" />
        @if (! $recipe->image_path && $recipe->image && $recipe->image_credit && $recipe->image_source)
        <p class="mt-2 text-sm text-stone-500">
            Foto: <a href="{{ $recipe->image_source }}" class="hover:underline" rel="noopener noreferrer">{{ $recipe->image_credit }} / Pexels</a>
        </p>
        @endif

        <h1 class="mt-8 font-display text-4xl font-bold sm:text-5xl">{{ $recipe->title }}</h1>
        <p class="mt-3 text-sm text-stone-500">
            <a href="{{ route('categories.recipes', $recipe->category->slug) }}"
                class="hover:text-brand-600 hover:underline">{{ $recipe->category->name }}</a>
            ·
            <a href="{{ route('users.recipes', $recipe->user) }}"
                class="hover:text-brand-600 hover:underline">{{ $recipe->user->name }}</a>
        </p>
        <p class="mt-3 text-lg text-stone-600">{{ $recipe->description }}</p>

        <div class="mt-6 flex flex-wrap gap-3 text-sm font-medium">
            <span class="rounded-full bg-white px-4 py-2 ring-1 ring-stone-200">⏱️ {{ $recipe->minutes }} min</span>
            <span class="rounded-full bg-white px-4 py-2 ring-1 ring-stone-200">🍽️ Serves {{ $recipe->servings }}</span>
            <span class="rounded-full bg-white px-4 py-2 text-stone-500 ring-1 ring-stone-200">
                Shared {{ $recipe->created_at->diffForHumans() }}
            </span>
        </div>

        <div class="mt-10 grid gap-10 md:grid-cols-3">
            <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                <h2 class="font-display text-2xl font-semibold">Ingredients</h2>

                <ul class="mt-4 space-y-3">
                    @foreach (explode("\n", $recipe->ingredients) as $ingredient)
                    <li class="flex gap-3">
                        <span class="mt-1.5 size-2 shrink-0 rounded-full bg-brand-500"></span>
                        {{ $ingredient }}
                    </li>
                    @endforeach
                </ul>
            </section>

            <section class="md:col-span-2">
                <h2 class="font-display text-2xl font-semibold">Method</h2>
                <ol class="mt-4 space-y-5">
                    @foreach (explode("\n", $recipe->instructions) as $step)
                    <li class="flex gap-4">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-semibold text-white">
                            {{ $loop->iteration }}
                        </span>
                        <p class="pt-1 leading-relaxed">{{ $step }}</p>
                    </li>
                    @endforeach
                </ol>
            </section>
        </div>
    </article>
</x-layout>
@props(['categories'])

<section>
        @foreach ( $categories as $category)
        <a href="{{ route('categories.recipes', $category) }}"
           class="mt-8 inline-block rounded-full bg-white px-6 py-3 font-semibold text-brand-700 shadow hover:bg-brand-50">
            {{ $category->name }}
        </a>
        @endforeach
    </section>
@props(['recipe', 'size' => 'text-7xl'])

<div {{ $attributes->merge(['class' => 'relative flex items-center justify-center overflow-hidden bg-linear-to-br from-brand-100 to-amber-100']) }}>
    @if ($recipe->image_url)
        <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" class="absolute inset-0 size-full object-cover">
    @else
        <span class="{{ $size }}">{{ $recipe->category->emoji }}</span>
    @endif

    {{ $slot }}
</div>

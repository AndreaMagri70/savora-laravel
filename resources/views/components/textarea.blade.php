@props(['label', 'name', 'value' => null, 'hint' => null])

<div>
    <label for="{{ $name }}" class="block text-sm font-semibold text-stone-700">{{ $label }}
    </label>

    @if ($hint)
        <p class="mt-1 text-sm text-stone-500">{{ $hint }}</p>
    @endif

    <textarea id="{{ $name }}" name="{{ $name }}"
              {{ $attributes->merge(['rows' => 6, 'class' => 'mt-2 block w-full rounded-xl border-0 bg-white px-4 py-3 ring-1 ring-stone-300 focus:ring-2 focus:ring-brand-500 focus:outline-none']) }}>{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

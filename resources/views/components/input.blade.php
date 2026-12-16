@props(['label', 'name', 'type' => 'text', 'value' => null])

<div>
    <label for="{{ $name }}" class="block text-sm font-semibold text-stone-700">{{ $label }}
    </label>

    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
           {{ $attributes->merge(['class' => 'mt-2 block w-full rounded-xl border-0 bg-white px-4 py-3 ring-1 ring-stone-300 focus:ring-2 focus:ring-brand-500 focus:outline-none'])
           }}>

    @error($name)
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

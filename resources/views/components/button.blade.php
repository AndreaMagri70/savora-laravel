<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-fullrounded-xl bg-brand-600 
    px-6 py-3 text-white shadow-sm hover:bg-brand-700']) }}>
    {{ $slot }}
</button>
@csrf

<x-input label="Recipe name" name="title" :value="$recipe->title" placeholder="Grandma's famous chicken pilau" required />

<div>
    <label for="category_id" class="block text-sm font-semibold text-stone-700">Category</label>

    <select id="category_id" name="category_id" required
            class="mt-2 block w-full rounded-xl border-0 bg-white px-4 py-3 ring-1 ring-stone-300 focus:ring-2 focus:ring-brand-500 focus:outline-none">
        <option value="">Choose a category...</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $recipe->category_id) == $category->id)>
                {{ $category->emoji }} {{ $category->name }}
            </option>
        @endforeach
    </select>
        @error('category_id')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<x-input label="Short description" name="description" :value="$recipe->description"
         placeholder="One line that makes people hungry" required />

<div class="grid gap-5 sm:grid-cols-2">
    <x-input label="Ready in (minutes)" name="minutes" type="number" min="1" :value="$recipe->minutes" required />
    <x-input label="Serves" name="servings" type="number" min="1" :value="$recipe->servings" required />
</div>

<x-textarea label="Ingredients" name="ingredients" :value="$recipe->ingredients"
    hint="Enter one ingredient per line, including the quantity." required />

<x-textarea label="Method" name="instructions" :value="$recipe->instructions"
    hint="Enter one step per line." required />

<div>
    <label for="image" class="block text-sm font-semibold text-stone-700">
        Photo <span class="font-normal text-stone-500">(optional)</span>
    </label>

    @if ($recipe->image_url)
        <img src="{{ $recipe->image_url }}" alt="" class="mt-2 h-32 rounded-xl object-cover">
    @endif

    <input id="image" name="image" type="file" accept="image/*"
           class="mt-2 block w-full text-sm text-stone-600 file:mr-4 file:rounded-full file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-700 hover:file:bg-brand-100">

    @error('image')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>


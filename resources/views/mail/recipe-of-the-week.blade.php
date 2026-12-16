<x-mail::message>
# {{ $recipe->category->emoji }} {{ $recipe->title }}

Discover our latest recipe: **{{ $recipe->title }}**.

> {{ $recipe->description }}

Ready in {{ $recipe->minutes }} minutes · Serves {{ $recipe->servings }} · by {{ $recipe->user->name }}

<x-mail::button :url="route('recipes.show', $recipe)">
Cook it tonight
</x-mail::button>

Happy cooking,<br>
{{ config('app.name') }}
</x-mail::message>

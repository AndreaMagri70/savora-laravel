<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'category_id',
    'title',
    'description',
    'ingredients',
    'instructions',
    'minutes',
    'servings',
])]
#[RouteKey('slug')]
class Recipe extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Recipe $recipe) {
            $recipe->slug = Str::slug($recipe->title).'-'.Str::lower(Str::random(5));
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

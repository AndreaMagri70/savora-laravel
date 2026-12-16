<?php

namespace App\Console\Commands;

use App\Mail\RecipeOfTheWeek;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[Signature('savora:recipe-of-the-week')]
#[Description('Email every cook the latest published recipe')]
class SendRecipeOfTheWeek extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $recipe = Recipe::with(['category', 'user'])->latest()->orderByDesc('id')->first();

        if (! $recipe) {
            $this->warn('There are no recipes to send.');

            return self::SUCCESS;
        }

        $users = User::all();

        foreach ($users as $user) {
            Mail::to($user)->queue(new RecipeOfTheWeek($recipe));
        }
        $this->info("Queued \"{$recipe->title}\" to {$users->count()} cooks.");

        return self::SUCCESS;
    }
}

<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreateIdea
{
    public function __construct(#[CurrentUser] protected User $user) {}

    public function handle(array $attributes): void
    {
        $user ??= Auth::user();
        $data = collect($attributes)->only([
            'title', 'status', 'description', 'links',
        ])->toArray();

        if ($attributes['photo'] ?? false) {
            $data['image_path'] = $attributes['photo']->store('ideas', 'public');

        }
        DB::transaction(function () use ($data, $attributes): void {
            $idea = $this->user->ideas()->create($data);
            $steps = collect($attributes['steps'] ?? [])->map(fn ($step): array => ['description' => $step]);

            $idea->steps()->createMany($steps);
        });
    }
}

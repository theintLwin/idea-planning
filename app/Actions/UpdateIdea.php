<?php

namespace App\Actions;

use App\Models\Idea;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UpdateIdea
{
    public function handle(array $attributes, Idea $idea): void
    {
        // dd($attributes);
        $data = collect($attributes)->only([
            'title', 'status', 'description',
        ])->toArray();
        // dd($data);
        // Handle links
        $data['links'] = ! empty($attributes['links'])
            ? $attributes['links']
            : null;

        if ($attributes['photo'] ?? false) {
            // Delete the previously saved photo.
            if ($idea->image_path) {
                Storage::disk('public')->delete($idea->image_path);
            }
            $data['image_path'] = $attributes['photo']->store('ideas', 'public');

        }
        DB::transaction(function () use ($data, $attributes, $idea): void {
            $idea->update($data);

            $idea->steps()->delete();
            $idea->steps()->createMany($attributes['steps'] ?? []);

        });
    }
}

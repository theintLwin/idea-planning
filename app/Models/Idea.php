<?php

namespace App\Models;

use App\Enums\IdeaStatus;
use App\Models\Team;
use Database\Factories\IdeaFactory;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Idea extends Model
{
    /** @use HasFactory<IdeaFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => IdeaStatus::Pending->value,
    ];

    public static function statusCount(User $user): Collection
    {
        $counts = $user->ideas()
            ->selectRaw('status, count(*) as status_count ')
            ->groupBy('status')->pluck('status_count', 'status');

        return collect(IdeaStatus::cases())
            ->mapWithKeys(fn ($status): array => [
                $status->value => $counts->get($status->value, 0),
            ])
            ->put('all', $user->ideas()->count());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function steps(): HasMany
    {
        return $this->hasMany(Step::class);
    }

    protected function casts(): array
    {
        return [
            'links' => AsArrayObject::class,
            'status' => IdeaStatus::class,
        ];
    }

    public function formattedDescription(): Attribute
    {
        return Attribute::get(fn ($value, $attributes) => str($attributes['description'])->markdown());
    }
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}

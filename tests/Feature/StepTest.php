<?php

use App\Models\Idea;
use App\Models\User;

it('toggles a step completion status for its owner', function (): void {
    $user = User::factory()->create();
    $idea = Idea::factory()->for($user)->create();
    $step = $idea->steps()->create([
        'description' => 'Finish the first task',
    ]);

    $this->actingAs($user)
        ->patch(route('steps.update', $step))
        ->assertRedirect(route('ideas.show', $idea));

    expect($step->fresh()->completed)->toBeTrue();
});

it('does not allow another user to update a step', function (): void {
    $owner = User::factory()->create();
    $idea = Idea::factory()->for($owner)->create();
    $step = $idea->steps()->create([
        'description' => 'Finish the first task',
    ]);

    $this->actingAs(User::factory()->create())
        ->patch(route('steps.update', $step))
        ->assertForbidden();

    expect($step->fresh()->completed)->toBeFalse();
});

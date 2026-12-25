<?php

declare(strict_types=1);

use App\Models\Idea;

test('it can format a description using markdown', function (): void {
    $idea = new Idea(['description' => 'This is a **Laravel** project.']);
    // dd($idea->formattedDescription);
    expect($idea->formattedDescription)->toEqual("<p>This is a <strong>Laravel</strong> project.</p>\n");
});

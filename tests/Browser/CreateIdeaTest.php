
<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('creates a new idea', function (): void {

    // Arrange: Create a user and authenticate them.
    $user = User::factory()->create();

    Auth::login($user);

    // Act: Visit the ideas page and submit the form.
    visit('/ideas')
        ->click('@create-idea-btn')

        ->fill('title', 'Some example title')
        ->click('@btn-status-in-progress')
        ->fill('description', 'Some example description')

        ->fill('@new-link', 'https://laravel.com')
        ->assertEnabled('@link-add-btn')
        ->click('@link-add-btn')

        // Add the second link.
        ->fill('@new-link', 'https://laracast.com')
        ->click('@link-add-btn')

        // Submit the form.
        ->click('@create-idea')
        ->assertPathIs('/ideas');
    expect($user->ideas()->first())->toMatchArray([
        'title' => 'Some example title',
        'status' => 'in-progress',
        'description' => 'Some example description',
        'links' => ['https://laravel.com', 'https://laracast.com'],
    ]);

});

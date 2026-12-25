<?php

use App\Models\User;
use App\Notifications\EmailChanged;
use Illuminate\Support\Facades\Notification;

it('requires authentication', function (): void {
    visit(route('profile.edit'))->assertPathIs('/login');
});
it('edits a profile', function (): void {
    $user = User::factory()->create();
    $originalEmail = $user->email;
    $this->actingAs($user);
    Notification::fake();

    visit(route('profile.edit'))->assertValue('name', $user->name)
        ->fill('name', 'new name')
        ->assertValue('email', $user->email)
        ->fill('email', 'new@email.com')
        ->click('@profile-update-button')
        ->assertSee('Your profile is updated!');

    Notification::assertSentOnDemand(EmailChanged::class, fn (EmailChanged $notification, $routes, $notifiable): bool => $notifiable->routes['mail'] === $originalEmail);
});

// it('notifies a user when updated', );

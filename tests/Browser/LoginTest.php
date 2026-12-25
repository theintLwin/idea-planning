<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('Login in a user', function (): void {
    $user = User::factory()->create([
        'password' => 'john1234',
    ]);
    visit('/login')
        ->fill('email', $user->email)
        ->fill('password', 'john1234')
        ->press('@login-btn')

        ->assertPathIs('/');
    $this->assertAuthenticated();

});
it('logout a user', function (): void {
    $user = User::factory()->create([
        'password' => 'john1234',
    ]);
    Auth::login($user);
    visit('/')
        ->click('@logout-btn')
        ->assertPathIs('/');
    $this->assertGuest();
});

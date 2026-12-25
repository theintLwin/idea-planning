<?php

use Illuminate\Support\Facades\Auth;

it('registers a new user', function (): void {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john@example.com')
        ->fill('password', 'john1234')
        ->press('@register-button')
        ->assertPathIs('/');

    $this->assertAuthenticated();
    expect(Auth::user())->toMatchArray([
        'name' => 'John Doe']);

});
it('requires a valid email', function (): void {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john123')
        ->fill('password', 'john1234')
        ->press('@register-button')
        ->assertPathIs('/register');

});

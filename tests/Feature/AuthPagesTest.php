<?php

use App\Models\User;

it('tests that login works', function () {
    $user = User::factory()->create([
        'password' => bcrypt('password123')
    ]);

    visit('/login')
        ->type('email', $user->email)
        ->type('password', 'password123')
        ->press('Log in')
        ->assertPathIs('/dashboard');

});


it('tests that mobile menu works', function () {
    $user = User::factory()->create([
        'password' => bcrypt('password123')
    ]);

    visit('/login')
        ->on()->mobile()
        ->type('email', $user->email)
        ->type('password', 'password123')
        ->press('Log in')
        ->assertPathIs('/dashboard')
        ->press('[data-sidebar=trigger]')
        ->assertVisible('Dashboard');
});
